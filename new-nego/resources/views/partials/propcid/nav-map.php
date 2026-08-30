<?php

/*
|--------------------------------------------------------------------------
| PropCid sidebar navigation map — one source of truth for all four roles
|--------------------------------------------------------------------------
| Shape:  'role' => [ ['Section caption', [ [label, route name, bi-icon, badge?], ... ]], ... ]
|
| Route names are resolved defensively through Route::has(): modules are
| delivered one at a time, so an item whose page has not been built yet renders
| as a disabled row instead of throwing a RouteNotFoundException. Nothing here
| touches routing itself — it only reads the route table.
*/

$pcNavMap = [
    'buyer' => [
        ['Overview', [
            ['Dashboard',          'buyer.dashboard',      'grid-1x2'],
            ['Discover properties', 'buyer.discover',       'buildings'],
            ['Saved properties',   'buyer.saved',          'heart'],
        ]],
        ['Negotiating', [
            ['My negotiations',    'buyer.negotiations',   'arrow-left-right'],
            ['Negotiation room',   'negotiation.room',     'chat-square-text', 'Live'],
            ['Offers',             'buyer.offers',         'cash-coin'],
            ['Counter offers',     'buyer.counter-offers', 'arrow-repeat'],
        ]],
        ['Workspace', [
            ['Meetings',           'workspace.meetings',   'calendar-event', '2'],
            ['Documents',          'workspace.documents',  'file-earmark-text'],
            ['Specialists',        'specialists.index',    'people'],
            ['Messages',           'workspace.messages',   'chat-dots', '3'],
        ]],
        ['Account', [
            ['Notifications',      'account.notifications', 'bell'],
            ['Profile',            'account.profile',      'person-circle'],
            ['Settings',           'account.settings',     'sliders'],
        ]],
    ],

    'seller' => [
        ['Overview', [
            ['Dashboard',          'seller.dashboard',            'grid-1x2'],
            ['My properties',      'seller.properties',           'houses'],
            ['Add property',       'seller.properties.create',    'plus-square'],
        ]],
        ['Deal flow', [
            ['Negotiations',       'seller.negotiations',         'arrow-left-right'],
            ['Buyer requests',     'seller.offers',               'inbox', '6'],
            ['Counter offers',     'seller.counter-offers',       'arrow-repeat'],
        ]],
        ['Workspace', [
            ['Meetings',           'workspace.meetings',          'calendar-event', '2'],
            ['Documents',          'workspace.documents',         'file-earmark-text'],
            ['Analytics',          'seller.analytics',            'graph-up-arrow'],
            ['Messages',           'workspace.messages',          'chat-dots', '3'],
        ]],
        ['Account', [
            ['Notifications',      'account.notifications',       'bell'],
            ['Settings',           'account.settings',            'sliders'],
        ]],
    ],

    'specialist' => [
        ['Overview', [
            ['Dashboard',            'specialist.dashboard',    'grid-1x2'],
            ['Assigned negotiations', 'specialist.assignments',  'briefcase'],
            ['Negotiation requests', 'specialist.requests',     'inbox', '4'],
        ]],
        ['Schedule', [
            ['Upcoming meetings',    'workspace.meetings',      'calendar-event'],
            ['Calendar',             'specialist.calendar',     'calendar3'],
            ['Documents',            'workspace.documents',     'file-earmark-text'],
            ['Messages',             'workspace.messages',      'chat-dots', '3'],
        ]],
        ['Practice', [
            ['Ratings',              'specialist.ratings',      'star'],
            ['Revenue',              'specialist.revenue',      'currency-rupee'],
            ['Performance',          'specialist.performance',  'speedometer2'],
            ['Profile',              'specialist.profile',      'person-badge'],
        ]],
    ],

    'admin' => [
        ['Overview', [
            ['Dashboard',              'admin.dashboard',      'grid-1x2'],
        ]],
        ['Trust & compliance', [
            ['User verification',      'admin.users',          'person-check', '12'],
            ['Property verification',  'admin.properties',     'house-check', '8'],
            ['Specialist applications', 'admin.specialists',    'patch-check', '5'],
        ]],
        ['Monitoring', [
            ['Negotiation monitoring', 'admin.negotiations',   'activity'],
            ['Reports',                'admin.reports',        'flag'],
            ['Analytics',              'admin.analytics',      'bar-chart'],
        ]],
        ['Platform', [
            ['Platform settings',      'admin.settings',       'gear'],
        ]],
    ],
];

$pcRoleMeta = [
    'buyer' => ['label' => 'Buyer workspace',      'tone' => 'pc-tone-brand',  'icon' => 'person'],
    'seller' => ['label' => 'Seller workspace',     'tone' => 'pc-tone-green',  'icon' => 'houses'],
    'specialist' => ['label' => 'Specialist workspace', 'tone' => 'pc-tone-violet', 'icon' => 'patch-check'],
    'admin' => ['label' => 'Admin console',        'tone' => 'pc-tone-slate',  'icon' => 'shield-check'],
];

return ['nav' => $pcNavMap, 'roles' => $pcRoleMeta];
