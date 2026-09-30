<?php

declare(strict_types=1);

namespace ZcCenter\ThinkPHP\Api;

use ZcCenter\ThinkPHP\Response;

/**
 * 中台标准 SAPI 接口集合。
 *
 * 生态产品特有接口应放在自己的 AbstractApi 子类中，不要继续堆叠到底层 Client。
 */
class Auth extends AbstractApi
{
    /**
     * @param array<string, mixed>|null $extra 可选扩展参数，如身份、地区等，原样透传到兑换结果
     */
    public function issueTicket(string $uuid, string $targetAppCode, ?array $extra = null): Response
    {
        $payload = [
            'uuid' => $uuid,
            'target_app_code' => $targetAppCode,
        ];
        if ($extra !== null) {
            $payload['extra'] = $extra;
        }

        return $this->post('/sapi/auth/ticket', $payload);
    }

    public function exchangeTicket(string $ticket): Response
    {
        return $this->post('/sapi/auth/ticket/exchange', ['ticket' => $ticket]);
    }
}
