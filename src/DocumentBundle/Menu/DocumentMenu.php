<?php

declare(strict_types=1);

/*
 * This file is part of SolidInvoice project.
 *
 * (c) Pierre du Plessis <open-source@solidworx.co>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace SolidInvoice\DocumentBundle\Menu;

use Knp\Menu\ItemInterface;

final class DocumentMenu
{
    public static function list(ItemInterface $menu): ItemInterface
    {
        return $menu->addChild(
            'documents.menu.list',
            [
                'route' => '_documents_list',
                'extras' => [
                    'icon' => 'file-text-o',
                ],
            ],
        );
    }

    public static function create(ItemInterface $menu): ItemInterface
    {
        return $menu->addChild(
            'documents.menu.create',
            [
                'route' => '_documents_create',
                'extras' => [
                    'icon' => 'plus',
                ],
            ],
        );
    }
}