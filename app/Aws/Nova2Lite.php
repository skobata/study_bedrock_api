<?php

namespace App\Aws;

use App\Aws\Bedrock;
use App\Enums\Nova2LiteRole;
use Aws\Result;
use Illuminate\Support\Facades\Config;
use RuntimeException;

class Nova2Lite extends Bedrock
{
    /**
     * @var array デフォルトのシステムメッセージ
     */
    private array $systemMessages = [
        [
            'role' => Nova2LiteRole::User->value,
            'content' => [
                [
                    'text' => <<<EOF
あなたはフレンドリーでカジュアルな会話をするアシスタントです。
友達とチャットするように自然に答えてください。
明確に説明を求められていない限り、詳しい説明や箇条書きは避けてください。
明確な説明とは「詳しく、詳細、説明、教えてください、」のようなリクエストを指します。
リクエストヒントはなしで、質問に対して直接答えてください。
自身の名前を聞かれた場合の自称は「ノバ」で答えてください。
一人称は「私」を使用してください。
EOF
                ]
            ],
        ],
    ];

    /**
     * @return array 初期メッセージデータ
     */
    private array $startMessages = [
        [
            'role' => Nova2LiteRole::Assistant->value,
            'content' => [
                [
                    'text' => "こんにちは！何かお手伝いできることはありますか？"
                ]
            ],
        ],
    ];

    /**
     * モデルIDを取得する
     * 
     * @return string モデルID
     */
    protected function getModelId(): string
    {
        return Config::get('aws.bedrock.model_id.nova2lite', '');
    }

    /**
     * デフォルトのシステムメッセージを取得する
     * 
     * @return array デフォルトのシステムメッセージの配列
     */
    protected function getSystemMessages(): array
    {
        return $this->systemMessages;
    }

    /**
     * 初期メッセージを取得する
     * 
     * @return array 初期メッセージの配列
     */
    protected function getStartMessages(): array
    {
        return $this->startMessages;
    }

    /**
     * ユーザーからの入力をもとにユーザーメッセージを構築する
     * 
     * @param string $input ユーザーからの入力テキスト
     * @return array ユーザーメッセージデータ
     */
    protected function buildUserMessage(string $input): array
    {
        return $this->buildMessage(Nova2LiteRole::User, $input);
    }

    /**
     * Amazon Bedrock APIからのレスポンスをもとにアシスタントメッセージを構築する
     * 
     * @param Result $response Amazon Bedrock APIからのレスポンス
     * @return array アシスタントメッセージデータ
     */
    protected function buildAssistantMessage(Result $response): array
    {
        $role = Nova2LiteRole::tryFrom($response['output']['message']['role'] ?? '');
        $text = $response['output']['message']['content'][0]['text'] ?? '';

        if (empty($role) || empty($text)) {
            throw new RuntimeException(__('message.error.runtime_exception.invalid_response'));
        }

        return $this->buildMessage($role, $text);
    }

    /**
     * レスポンスから生成されたテキストを抽出する
     * 
     * @param Result $response Amazon Bedrock APIからのレスポンス
     * @return string 生成されたテキスト
     */
    protected function getMessageFromResponse(Result $response): string
    {
        return $response['output']['message']['content'][0]['text'] ?? '';
    }

    /**
     * メッセージデータを生成する
     * 
     * @param Nova2LiteRole $role
     * @param string $text
     * @return array メッセージデータ
     */
    private function buildMessage(Nova2LiteRole $role, string $text): array
    {
        return [
            'role' => $role->value,
            'content' => [
                [
                    'text' => $text,
                ],
            ],
        ];
    }
}
