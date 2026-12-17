<?php
/**
 * Video Utils plugin for Craft CMS 6.x
 *
 * Twig filter to get the video id of youtube or Vimeo URL.
 *
 * @link      https://github.com/aodihis
 * @copyright Copyright (c) 2021 aodihis
 */

namespace aodihis\videoutils;

use aodihis\videoutils\twigextensions\VideoUtilsTwigExtension;
use CraftCms\Cms\Plugin\Plugin;
use CraftCms\Cms\Support\Facades\Twig;

/**
 * @author    aodihis
 * @since     1.0.0
 */
class VideoUtils extends Plugin
{
    public function boot(): void
    {
        Twig::registerExtension(new VideoUtilsTwigExtension());
    }
}
