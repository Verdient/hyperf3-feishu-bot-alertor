<?php

declare(strict_types=1);

namespace Verdient\Hyperf3\FeiShuBotAlertor;

class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'alertor' => [
                'alertors' => [
                    FeiShuBotAlertor::class
                ]
            ]
        ];
    }
}
