<?php

declare(strict_types=1);

namespace ZcCenter\ThinkPHP\Api;

use ZcCenter\ThinkPHP\Response;

/**
 * 广告 SAPI。
 *
 * @see docs/sapi/广告.md
 */
class Ad extends AbstractApi
{
    /**
     * 列出当前应用可访问的已发布广告。
     *
     * POST /sapi/ad/list
     *
     * @param array{page?: int, page_size?: int, keyword?: string, media_type?: int, last_uuid?: string} $params
     */
    public function list(array $params = []): Response
    {
        return $this->post('/sapi/ad/list', $params);
    }

    /**
     * 按 UUID 获取广告详情。
     *
     * POST /sapi/ad/detail
     */
    public function detail(string $uuid): Response
    {
        return $this->post('/sapi/ad/detail', [
            'uuid' => $uuid,
        ]);
    }

    /**
     * 按 source_ref 幂等上报广告。
     *
     * POST /sapi/ad/report
     *
     * @param array<string, mixed> $ad
     */
    public function report(array $ad): Response
    {
        return $this->post('/sapi/ad/report', $ad);
    }
}
