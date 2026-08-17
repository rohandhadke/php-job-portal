<?php
/** Sidebar — Institute Dashboard */
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$menuItems = [
    ['url' => '/institute/dashboard',      'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z', 'label' => 'Dashboard'],
    ['url' => '/institute/profile',        'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Institute Profile'],
    ['url' => '/institute/courses',        'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'label' => 'My Courses'],
    ['url' => '/institute/courses/create', 'icon' => 'M12 4v16m8-8H4', 'label' => 'Create Course'],
];
?>
<aside class="w-64 bg-white border-r border-gray-200 min-h-[calc(100vh-4rem)] hidden lg:block shrink-0">
    <nav class="p-4 space-y-1">
        <p class="px-3 mb-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Institute Panel</p>
        <?php foreach ($menuItems as $item): ?>
            <?php $isActive = $currentPath === $item['url']; ?>
            <a href="<?= $item['url'] ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?= $isActive ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <svg class="w-5 h-5 <?= $isActive ? 'text-primary-500' : 'text-gray-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"/></svg>
                <?= $item['label'] ?>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>
