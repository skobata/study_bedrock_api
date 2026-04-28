<?php

namespace App\Http\Controllers;

use App\Aws\Nova2Lite;
use App\Http\Requests\Nova2Lite\TalkRequest;
use Illuminate\Http\Request;

class Nova2LiteController extends Controller
{
    /**
     * ユーザーからの入力を受け取り、Nova2Liteクラスを使用して応答を生成する
     * 
     * @param Request $request HTTPリクエストオブジェクト
     * @param Nova2Lite $nova2Lite Nova2Liteクラスのインスタンス
     */
    public function talk(
        TalkRequest $request,
        Nova2Lite $nova2Lite
    ) {
        return response()->json([
            'reply' => $nova2Lite->generateText(
                $request->validated('message')
            ),
        ]);
    }

    /**
     * 現在の会話履歴を取得する
     * 
     * @param Nova2Lite $nova2Lite Nova2Liteクラスのインスタンス
     */
    public function getHistory(Nova2Lite $nova2Lite)
    {
        return response()->json(array_map(function ($item) {
            return [
                'sender' => $item['role'],
                'text' => $item['content'][0]['text'] ?? '',
            ];
        }, $nova2Lite->getHistory()));
    }
}
