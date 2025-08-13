<?php

use yii\data\ArrayDataProvider;
use yii\grid\GridView;

/**
 * @var ArrayDataProvider $authors
 */

echo GridView::widget([
    'dataProvider'     => $authors,
    'columns'          => [
        [
            'attribute'      => 'id',
        ],
        [
            'attribute'      => 'family',
        ],
        [
            'attribute'      => 'first_name',
        ],
        [
            'attribute'      => 'second_name',
        ],
    ],
]);
