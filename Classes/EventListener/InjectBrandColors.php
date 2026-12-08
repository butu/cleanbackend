<?php

declare(strict_types=1);

namespace Bu2media\CleanBackend\EventListener;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Http\ApplicationType;
use TYPO3\CMS\Core\Page\Event\BeforeStylesheetsRenderingEvent;

/**
 * Overrides the theme's two base colours with the values from the extension
 * configuration; all other shades are derived from them in CSS.
 */
#[AsEventListener('clean-backend/brand-colors')]
final readonly class InjectBrandColors
{
    // Hex or a plain colour function only: the value is written into a style
    // block, so anything that could close the declaration is rejected.
    private const COLOR_PATTERN = '/^(#[0-9a-f]{3,8}|(rgb|rgba|hsl|hsla|oklch|oklab)\([0-9a-z.%,\s\/+-]+\))$/i';

    private const PROPERTIES = [
        'primaryColor' => '--clean-primary',
        'secondaryColor' => '--clean-secondary',
    ];

    public function __construct(
        private ExtensionConfiguration $extensionConfiguration,
    ) {}

    public function __invoke(BeforeStylesheetsRenderingEvent $event): void
    {
        if (!$event->isInline() || $event->isPriority() || !$this->isBackendRequest()) {
            return;
        }

        $declarations = [];
        foreach (self::PROPERTIES as $option => $property) {
            $value = trim((string)($this->getConfiguration()[$option] ?? ''));
            if ($value !== '' && preg_match(self::COLOR_PATTERN, $value) === 1) {
                $declarations[] = $property . ':' . $value;
            }
        }
        if ($declarations === []) {
            return;
        }

        // :root raises specificity above the theme's own token block, which
        // loads as a file and would otherwise win by order. The login page has
        // no data-theme and is matched through its wrapper instead.
        $event->getAssetCollector()->addInlineStyleSheet(
            'clean-backend-brand-colors',
            ':root[data-theme^=clean],:root:has(.typo3-login){' . implode(';', $declarations) . '}',
            [],
            ['csp' => true]
        );
    }

    private function getConfiguration(): array
    {
        try {
            return (array)$this->extensionConfiguration->get('clean_backend');
        } catch (\Throwable) {
            return [];
        }
    }

    // The event carries no request, so the global one is the only way to tell
    // backend from frontend rendering.
    private function isBackendRequest(): bool
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        return $request instanceof ServerRequestInterface
            && ApplicationType::fromRequest($request)->isBackend();
    }
}
