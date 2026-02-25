<?php

declare(strict_types=1);

namespace Verdient\Hyperf3\FeiShuBotAlertor;

use Override;
use Symfony\Component\Console\Input\ArgvInput;
use Verdient\Hyperf3\Exception\AlertorInterface;
use Verdient\Hyperf3\Exception\ExceptionOccurredEvent;
use Verdient\Hyperf3\FeiShu\Bot\Builder\TemplateBuilder;
use Verdient\Hyperf3\FeiShu\Bot\FeiShuBot;
use Verdient\Hyperf3\Struct\Result;

use function Hyperf\Config\config;

/**
 * 飞书机器人报警器
 *
 * @author Verdient。
 */
class FeiShuBotAlertor implements AlertorInterface
{
    /**
     * 机器人标识集合
     *
     * @author Verdient。
     */
    protected $botKeys = [];

    /**
     * 模版编号
     *
     * @author Verdient。
     */
    protected ?string $templateId = null;

    /**
     * 模版版本
     *
     * @author Verdient。
     */
    protected ?string $templateVersion = null;

    /**
     * @author Verdient。
     */
    public function __construct()
    {
        $this->botKeys = config('alertor.fei_shu_bot.keys', []);
        $this->templateId = config('alertor.fei_shu_bot.template_id', null);
        $this->templateVersion = config('alertor.fei_shu_bot.template_version', null);
    }

    /**
     * @author Verdient。
     */
    #[Override]
    public function alert(ExceptionOccurredEvent $event): Result
    {
        if (empty($this->botKeys) || empty($this->templateId)) {
            return Result::succeed();
        }

        $message = $this->buildMessage($event);

        foreach ($this->botKeys as $botKey) {
            FeiShuBot::create($botKey)
                ->send(
                    TemplateBuilder::create()
                        ->setTemplateId($this->templateId, $this->templateVersion)
                        ->setVariables([
                            'markdown' => $message
                        ])
                );
        }

        return Result::succeed();
    }

    /**
     * 构建消息
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildMessage(ExceptionOccurredEvent $event): string
    {
        return MarkdownBuilder::create()
            ->h3($this->buildTitle($event))
            ->text($this->buildEnv($event))
            ->newLine()
            ->newLine()
            ->bold($this->buildDescription($event))
            ->newLine()
            ->newLine()
            ->bold($this->buildPosition($event))
            ->newLine()
            ->codeBlock($this->buildCode($event), 'php')
            ->codeBlock($this->buildTrace($event))
            ->get();
    }

    /**
     * 构建标题
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildTitle(ExceptionOccurredEvent $event): string
    {
        return '🚑🚑🚑 粗事了 粗大事了 [' . get_class($event->throwable) . ']‼️';
    }

    /**
     * 构建描述
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildEnv(ExceptionOccurredEvent $event): string
    {
        $result = '[' . $event->appEnv . '] [' . $event->appName . ']';

        if ($event->request) {
            $result .= ' [' . (string) $event->request->getUri() . ']';
        } else {
            $result .= ' [php bin/hyperf.php ' . (string) new ArgvInput() . ']';
        }

        return $result;
    }

    /**
     * 构建描述
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildDescription(ExceptionOccurredEvent $event): string
    {
        return '🫨 ' . $event->throwable->getMessage();
    }

    /**
     * 构建位置
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildPosition(ExceptionOccurredEvent $event): string
    {
        return  $event->throwable->getFile() . ':' . $event->throwable->getLine();
    }

    /**
     * 构建代码
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildCode(ExceptionOccurredEvent $event): string
    {
        $codeLines = $this->getCodeLines($event, 3);

        $commonPrefix = $this->getCommonPrefix($codeLines);

        $result = [];

        foreach ($codeLines as $value) {

            if ($commonPrefix) {
                $value = substr($value, strlen($commonPrefix));
            }

            if (trim($value) === '') {
                $value = '';
            }

            $result[] = $value;
        }

        return implode(PHP_EOL, $result);
    }

    /**
     * 获取附近的代码行
     *
     * @param ExceptionOccurredEvent $event 异常事件
     * @param int $additional 额外获取的行数
     *
     * @author Verdient。
     */
    protected function getCodeLines(ExceptionOccurredEvent $event, int $additional = 0): array
    {
        if ($additional < 0) {
            $additional = 0;
        }

        $lines = explode(PHP_EOL, file_get_contents($event->throwable->getFile()));

        $startIndex = $event->throwable->getLine() - $additional - 1;

        $endIndex = $event->throwable->getLine() + $additional - 1;

        if ($startIndex < 0) {
            $startIndex = 0;
        }

        $maxIndex = count($lines) - 1;

        if ($endIndex > $maxIndex) {
            $endIndex = $maxIndex;
        }

        $result = [];

        for ($index = $startIndex; $index <= $endIndex; $index++) {
            $result[] = $lines[$index];
        }

        return $result;
    }

    /**
     * 获取公共前缀
     *
     * @param array $codeLines 代码行
     *
     * @author Verdient。
     */
    protected function getCommonPrefix(array $codeLines): ?string
    {
        $prefixes = [];

        foreach ($codeLines as $codeLine) {
            if (trim($codeLine) === '') {
                continue;
            }

            $prefix = preg_replace('/^([\s\t]*)\S.*/', '$1', $codeLine);

            if ($prefix === '') {
                return null;
            }

            $prefixes[] = $prefix;
        }

        if (empty($prefix)) {
            return null;
        }

        $commonPrefix = '';

        $commonPrefix = $prefixes[0];

        foreach ($prefixes as $prefix) {
            while (strpos($prefix, $commonPrefix) !== 0) {
                $commonPrefix = substr($commonPrefix, 0, -1);
            }
        }

        return $commonPrefix ?: null;
    }

    /**
     * 构建调用堆栈
     *
     * @param ExceptionOccurredEvent $event 异常事件
     *
     * @author Verdient。
     */
    protected function buildTrace(ExceptionOccurredEvent $event): string
    {
        $lines = explode(PHP_EOL, $event->throwable->getTraceAsString());

        if (count($lines) > 8) {
            $lines = array_slice($lines, 0, 8);
        }

        foreach ($lines as &$line) {
            $line = str_replace(BASE_PATH . DIRECTORY_SEPARATOR, '', $line);
        }

        return implode("\n", $lines);
    }
}
