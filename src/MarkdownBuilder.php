<?php

declare(strict_types=1);

namespace Verdient\Hyperf3\FeiShuBotAlertor;

/**
 * Markdown 格式构造器
 *
 * @author Verdient。
 */
class MarkdownBuilder
{
    /**
     * 内容
     *
     * @author Verdient。
     */
    protected string $content = '';

    /**
     * 创建实例
     *
     * @author Verdient。
     */
    public static function create(): static
    {
        return new static;
    }

    /**
     * 文本
     *
     * @param string $text 要的文本
     *
     * @author Verdient。
     */
    public function text(string $text): static
    {
        $this->content .= $text;

        return $this;
    }

    /**
     * 一级标题
     *
     * @param string $text 标题文本
     *
     * @author Verdient。
     */
    public function h1(string $text): static
    {
        $this->content .= "# $text\n\n";

        return $this;
    }

    /**
     * 二级标题
     *
     * @param string $text 标题文本
     *
     * @author Verdient。
     */
    public function h2(string $text): static
    {
        $this->content .= "## $text\n\n";

        return $this;
    }

    /**
     * 三级标题
     *
     * @param string $text 标题文本
     *
     * @author Verdient。
     */
    public function h3(string $text): static
    {
        $this->content .= "### $text\n\n";

        return $this;
    }

    /**
     * 加粗文本
     *
     * @param string $text 要加粗的文本
     *
     * @author Verdient。
     */
    public function bold(string $text): static
    {
        $this->content .= "**$text**";

        return $this;
    }

    /**
     * 斜体文本
     *
     * @param string $text 要斜体的文本
     *
     * @author Verdient。
     */
    public function italic(string $text): static
    {
        $this->content .= "*$text*";

        return $this;
    }

    /**
     * 删除线文本
     *
     * @param string $text 要删除线的文本
     *
     * @author Verdient。
     */
    public function strikeThrough(string $text): static
    {
        $this->content .= "~~$text~~";

        return $this;
    }

    /**
     * 行内代码
     *
     * @param string $code 代码内容
     *
     * @author Verdient。
     */
    public function inlineCode(string $code): static
    {
        $this->content .= "`$code`";

        return $this;
    }

    /**
     * 代码块
     *
     * @param string $code 代码内容
     * @param ?string $language 编程语言(可选)
     *
     * @author Verdient。
     */
    public function codeBlock(string $code, ?string $language = null): static
    {
        $this->content .= "```$language\n$code\n```\n\n";

        return $this;
    }

    /**
     * 无序列表
     *
     * @param array $items 列表项数组
     *
     * @author Verdient。
     */
    public function unorderedList(array $items): static
    {
        foreach ($items as $item) {
            $this->content .= "- $item\n";
        }

        $this->content .= "\n";

        return $this;
    }

    /**
     * 有序列表
     *
     * @param array $items 列表项数组
     *
     * @author Verdient。
     */
    public function orderedList(array $items): static
    {
        foreach ($items as $index => $item) {
            $this->content .= ($index + 1) . ". $item\n";
        }
        $this->content .= "\n";

        return $this;
    }

    /**
     * 引用
     *
     * @param string $text 引用文本
     *
     * @author Verdient。
     */
    public function blockQuote(string $text): static
    {
        $this->content .= "> $text\n\n";

        return $this;
    }

    /**
     * 水平分割线
     *
     * @author Verdient。
     */
    public function hr(): static
    {
        $this->content .= "---\n\n";

        return $this;
    }

    /**
     * 链接
     *
     * @param string $text 链接文本
     * @param string $url 链接地址
     *
     * @author Verdient。
     */
    public function link(string $text, string $url): static
    {
        $this->content .= "[$text]($url)";

        return $this;
    }

    /**
     * 图片
     *
     * @param string $alt 图片描述
     * @param string $url 图片地址
     * @param ?string $title 图片标题(可选)
     *
     * @author Verdient。
     */
    public function image(string $alt, string $url, ?string $title = null): static
    {
        $titlePart = $title ? " \"$title\"" : '';
        $this->content .= "![$alt]($url$titlePart)";

        return $this;
    }

    /**
     * 换行
     *
     * @author Verdient。
     */
    public function newLine(): static
    {
        $this->content .= "\n";

        return $this;
    }

    /**
     * 获取生成的Markdown内容
     *
     * @author Verdient。
     */
    public function get(): string
    {
        return $this->content;
    }
}
