<?php

namespace App\Aws;

use App\Auth\UserAuth;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Result;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

abstract class Bedrock
{
    /**
     * @var string 会話履歴キャッシュキー
     */
    private const CACHE_KEY = 'bedrock_messages_cache:%s:%d';

    /**
     * @var int 会話履歴の最大保持数
     */
    protected int $messageCacheLength = 100;

    /**
     * @var int キャッシュの有効期限（時間単位）
     */
    protected int $cacheTtlHours = 2;

    /**
     * @var int|null ログインユーザーのID
     */
    private ?int $userId = null;

    /**
     * @var ?BedrockRuntimeClient Amazon Bedrock Runtime Client
     */
    protected ?BedrockRuntimeClient $client = null;

    /**
     * @var array 会話履歴を保持する配列
     */
    protected array $messages = [];


    /**
     * Bedrock constructor.
     */
    public function __construct(
        private float $temperature = 0.7,
        private float $topP = 0.9,
        private int $maxTokens = 200
    ) {
        $this->client = new BedrockRuntimeClient([
            'version' => 'latest',
            'region' => config('aws.bedrock.region'),
            'credentials' => [
                'key' => config('aws.bedrock.key'),
                'secret' => config('aws.bedrock.secret'),
            ],
        ]);

        // ログインユーザーのIDを取得
        $this->userId = UserAuth::user()?->id;

        // ユーザーIDが設定されている場合、キャッシュから会話履歴を読み込む
        $this->messages = $this->getCachedMessages();
    }

    /**
     * Bedrock destructor.
     */
    public function __destruct()
    {
        // 会話履歴をキャッシュに保存
        $this->setMessagesToCache();
    }

    /**
     * テキストを生成
     * 
     * @param string $input ユーザーからの入力テキスト
     * @return string 生成されたテキスト
     */
    public function generateText(string $input): string
    {
        // ユーザーからの入力を会話履歴に追加
        $this->messages[] = $this->buildUserMessage($input);

        // Amazon Bedrock APIを呼び出してレスポンスを取得
        $response = $this->client->converse([
            'modelId' => $this->getModelId(),
            'messages' => array_merge($this->getSystemMessages(), $this->getStartMessages(), $this->messages),
            "temperature" => $this->temperature,
            "top_p" => $this->topP,
            "max_tokens" => $this->maxTokens
        ]);

        // レスポンスから生成されたテキストを抽出
        $this->messages[] = $this->buildAssistantMessage($response);

        // 会話履歴の最大保持数を超えた場合、古いメッセージを削除する
        $this->messages = array_values(
            array_slice($this->messages, -$this->messageCacheLength)
        );

        // 生成されたテキストを返す
        return $this->getMessageFromResponse($response);
    }

    /**
     * キャッシュされた会話履歴をクリアする
     * 
     * @return void
     */
    public function clearCachedMessages(): void
    {
        if ($this->userId === null) {
            return;
        }
        $cacheKey = sprintf(self::CACHE_KEY, $this->getModelId(), $this->userId);
        Cache::forget($cacheKey);
        $this->messages = [];
    }

    /**
     * 現在の会話履歴を取得する
     * 
     * @return array 現在の会話履歴
     */
    public function getHistory(): array
    {
        return array_merge($this->getStartMessages(), $this->messages);
    }

    /**
     * キャッシュから会話履歴を復元する
     * 
     * @return array キャッシュから復元された会話履歴
     */
    private function getCachedMessages(): array
    {
        if ($this->userId === null) {
            return [];
        }
        $cacheKey = sprintf(self::CACHE_KEY, $this->getModelId(), $this->userId);
        $cachedMessages = Cache::get($cacheKey, []);
        return is_array($cachedMessages) ? $cachedMessages : [];
    }

    /**
     * 会話履歴をキャッシュに保存する
     * 
     * @return void
     */
    private function setMessagesToCache(): void
    {
        if ($this->userId === null) {
            return;
        }
        $cacheKey = sprintf(self::CACHE_KEY, $this->getModelId(), $this->userId);
        Cache::put($cacheKey, $this->messages, Carbon::now()->addHours($this->cacheTtlHours));
    }

    /**
     * モデルIDを取得する
     * 
     * @return string モデルID
     */
    abstract protected function getModelId(): string;


    /**
     * システムメッセージを取得する
     * 
     * @return array システムメッセージの配列
     */
    abstract protected function getSystemMessages(): array;

    /**
     * 初期メッセージを取得する
     * 
     * @return array 初期メッセージの配列
     */
    abstract protected function getStartMessages(): array;

    /**
     * ユーザーメッセージを構築する
     * 
     * @param string $input ユーザーからの入力テキスト
     * @return array ユーザーメッセージの配列
     */
    abstract protected function buildUserMessage(string $input): array;

    /**
     * アシスタントメッセージを構築する
     * 
     * @param Result $response Amazon Bedrock APIからのレスポンス
     * @return array アシスタントメッセージの配列
     */
    abstract protected function buildAssistantMessage(Result $response): array;

    /**
     * レスポンスから生成されたテキストを抽出する
     * 
     * @param Result $response Amazon Bedrock APIからのレスポンス
     * @return string 生成されたテキスト
     */
    abstract protected function getMessageFromResponse(Result $response): string;
}
