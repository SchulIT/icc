<?php

namespace App\Exam\Entity;

use Override;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum PageOrientation: string implements TranslatableInterface {
    case Portrait = 'portrait';
    case Landscape = 'landscape';

    #[Override]
    public function trans(TranslatorInterface $translator, ?string $locale = null): string {
        return $translator->trans(
            sprintf('page_orientation.%s', $this->value),
            domain: 'enums',
            locale: $locale
        );
    }
}
