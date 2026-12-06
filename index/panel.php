<?php

if ('POST' === $_SERVER['REQUEST_METHOD'] && '.state' === $_['path'] && empty($_POST['state']['y']['outdoorsy']['page']['header'])) {
    // Set default value to `false`
    $_POST['state']['y']['outdoorsy']['page']['header'] = false;
}

Hook::set('_', function ($_) use ($link, $state) {
    if ('.state' === $_['path']) {
        $time = new Time;
        $patterns = [];
        foreach ([
            '%A, %B %d, %Y',
            '%A, %d %B %Y',
            '%F %T',
            '%Y/%m/%d %I:%M %p',
            '%Y/%m/%d %T',
            '%c',
            '%x',
        ] as $pattern) {
            $patterns[$pattern] = $time($pattern);
        }
        $lot = [];
        foreach (Pages::from(LOT . D . 'page', x\page\x())->sort([1, 'title']) as $v) {
            $lot[strtr($v->link, [
                $link->base . '/' => '/'
            ])] = $v->title;
        }
        $_['lot']['desk']['lot']['form']['lot'][1]['lot']['tabs']['lot']['blog']['lot']['fields'] = [
            'lot' => [],
            'type' => 'fields'
        ];
        $_['lot']['desk']['lot']['form']['lot'][1]['lot']['tabs']['lot']['blog']['lot']['fields']['lot']['time-pattern'] = [
            'block' => true,
            'lot' => $patterns,
            'name' => 'state[y][outdoorsy][page][time][pattern]',
            'stack' => 110,
            'title' => 'Date/Time',
            'type' => 'item',
            'value' => $state->y->outdoorsy->page->time->pattern ?? '%F %T'
        ];
        $_['lot']['desk']['lot']['form']['lot'][1]['lot']['tabs']['lot']['blog']['lot']['fields']['lot']['options'] = [
            'lot' => [
                'header' => 'Show page header on pages layout.'
            ],
            'name' => 'state[y][outdoorsy][page]',
            'stack' => 120,
            'title' => 'Options',
            'type' => 'items',
            'values' => [
                'header' => !empty($state->y->outdoorsy->page->header) ? true : null
            ]
        ];
        $_['lot']['desk']['lot']['form']['lot'][1]['lot']['tabs']['lot']['blog']['lot']['fields']['lot']['sub-blog'] = [
            'description' => 'Choose default page for the blog route.',
            'lot' => $lot,
            'name' => 'state[sub-log]',
            'stack' => 130,
            'title' => 'Route',
            'type' => 'option',
            'value' => $state->subLog
        ];
    }
    return $_;
}, 0);