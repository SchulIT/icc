<?php

namespace App\Infrastructure\Markdown;

use League\CommonMark\ConverterInterface;
use Psr\Cache\CacheItemPoolInterface;

class Markdown {
    public function __construct(private readonly ConverterInterface $converter, private readonly CacheItemPoolInterface $cache)
    {
    }

    public function convertToHtml(string $markdown): string {
        $markdown = str_replace(mb_chr(160, 'UTF-8'), ' ', $markdown);

        $hash = hash('sha512', $markdown);
        $key = sprintf('markdown.%s', $hash);

        $item = $this->cache->getItem($key);

        if(!$item->isHit()) {
            $html = $this->converter->convert($markdown)->getContent();
            $item->set($html);
            $this->cache->save($item);
        }

        return $item->get();
    }
}
