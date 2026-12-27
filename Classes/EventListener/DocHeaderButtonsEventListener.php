<?php

declare(strict_types=1);

namespace MiniFranske\FsMediaGallery\EventListener;

use MiniFranske\FsMediaGallery\Service\AbstractBeAlbumButtons;
use TYPO3\CMS\Backend\Routing\Route;
use TYPO3\CMS\Backend\Template\Components\ModifyButtonBarEvent;
use TYPO3\CMS\Core\Imaging\Icon;
use TYPO3\CMS\Backend\Template\Components\ComponentFactory;

class DocHeaderButtonsEventListener extends AbstractBeAlbumButtons
{
    public function __construct(
        private readonly ComponentFactory $componentFactory
    ) {
    }

    public function __invoke(ModifyButtonBarEvent $event): void
    {
        $request = $event->getRequest();
        $buttons = $event->getButtons();
        $route = $request->getAttribute('route');

        if (
            $route instanceof Route
            && (
                $route->getPath() === '/file/FilelistList/'
                || $route->getPath() === '/module/file/FilelistList'
                || $route->getPath() === '/module/file/list'
            )
        ) {
            $id = (string)($request->getParsedBody()['id'] ?? $request->getQueryParams()['id'] ?? '');
            foreach ($this->generateButtons($id) as $buttonInfo) {
                $button = $this->componentFactory->createLinkButton();

                $button->setShowLabelText(true);
                $button->setIcon($buttonInfo['icon']);
                $button->setTitle($buttonInfo['title']);

                if (str_starts_with((string)$buttonInfo['url'], 'alert')) {
                    $button->setClasses('t3js-modal-trigger')
                        ->setDataAttributes([
                            'severity' => 'warning',
                            'title' => $buttonInfo['title'],
                            'content' => htmlspecialchars(substr((string)$buttonInfo['url'], 6)),
                        ]);
                } else {
                    $button->setHref($buttonInfo['url']);
                }
                $buttons['left'][2][] = $button;
            }
        }

        $event->setButtons($buttons);
    }

    protected function createLink(string $title, string $shortTitle, Icon $icon, string $url, bool $addReturnUrl = true): array
    {
        return [
            'title' => $title,
            'icon' => $icon,
            'url' => $url . ($addReturnUrl ? '&returnUrl=' . rawurlencode($_SERVER['REQUEST_URI']) : ''),
        ];
    }
}
