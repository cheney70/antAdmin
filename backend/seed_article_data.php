<?php

require_once __DIR__.'/vendor/autoload.php';

use Cheney\AdminSystem\Models\Article;
use Cheney\AdminSystem\Models\ArticleCategory;
use Cheney\AdminSystem\Models\ArticleTag;
use Cheney\AdminSystem\Models\Admin;

// 初始化 Laravel 应用
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// 启动应用
$kernel->bootstrap();

// 确保脚本在应用上下文中运行
Illuminate\Support\Facades\DB::connection()->getPdo();

echo "=== 开始填充文章系统数据 ===\n";

// 获取管理员用户
$admin = Admin::first();
if (!$admin) {
    echo "错误：没有找到管理员用户\n";
    exit(1);
}

echo "管理员ID: {$admin->id}\n";

// 创建文章分类
echo "\n=== 创建文章分类 ===\n";
$categories = [
    ['name' => '技术分享', 'slug' => 'tech-share', 'description' => '分享技术相关的文章', 'parent_id' => 0, 'sort_order' => 1, 'status' => 1, 'icon' => 'code'],
    ['name' => '生活随笔', 'slug' => 'life-essay', 'description' => '记录生活中的点滴', 'parent_id' => 0, 'sort_order' => 2, 'status' => 1, 'icon' => 'book'],
    ['name' => '产品介绍', 'slug' => 'product-intro', 'description' => '介绍各类产品', 'parent_id' => 0, 'sort_order' => 3, 'status' => 1, 'icon' => 'gift'],
    ['name' => '行业动态', 'slug' => 'industry-news', 'description' => '分享行业最新动态', 'parent_id' => 0, 'sort_order' => 4, 'status' => 1, 'icon' => 'global'],
    ['name' => '教程指南', 'slug' => 'tutorial-guide', 'description' => '提供各类教程和指南', 'parent_id' => 0, 'sort_order' => 5, 'status' => 1, 'icon' => 'read'],
];

$categoryIds = [];
foreach ($categories as $category) {
    $existingCategory = ArticleCategory::where('slug', $category['slug'])->first();
    if ($existingCategory) {
        $categoryIds[] = $existingCategory->id;
        echo "分类已存在: {$category['name']} (ID: {$existingCategory->id})\n";
    } else {
        $newCategory = ArticleCategory::create($category);
        $categoryIds[] = $newCategory->id;
        echo "创建分类: {$category['name']} (ID: {$newCategory->id})\n";
    }
}

// 创建文章标签
echo "\n=== 创建文章标签 ===\n";
$tags = [
    ['name' => 'PHP', 'slug' => 'php', 'color' => '#777BB4'],
    ['name' => 'Laravel', 'slug' => 'laravel', 'color' => '#FF2D20'],
    ['name' => 'Vue.js', 'slug' => 'vuejs', 'color' => '#4FC08D'],
    ['name' => 'JavaScript', 'slug' => 'javascript', 'color' => '#F7DF1E'],
    ['name' => 'MySQL', 'slug' => 'mysql', 'color' => '#4479A1'],
    ['name' => 'Redis', 'slug' => 'redis', 'color' => '#DC382D'],
    ['name' => '前端开发', 'slug' => 'frontend', 'color' => '#61DAFB'],
    ['name' => '后端开发', 'slug' => 'backend', 'color' => '#68A063'],
    ['name' => '数据库', 'slug' => 'database', 'color' => '#00758F'],
    ['name' => '架构设计', 'slug' => 'architecture', 'color' => '#F05032'],
];

$tagIds = [];
foreach ($tags as $tag) {
    $existingTag = ArticleTag::where('slug', $tag['slug'])->first();
    if ($existingTag) {
        $tagIds[] = $existingTag->id;
        echo "标签已存在: {$tag['name']} (ID: {$existingTag->id})\n";
    } else {
        $newTag = ArticleTag::create($tag);
        $tagIds[] = $newTag->id;
        echo "创建标签: {$tag['name']} (ID: {$newTag->id})\n";
    }
}

// 创建文章数据
echo "\n=== 创建文章数据 ===\n";
$articles = [
    [
        'title' => 'Laravel 8 新特性详解',
        'slug' => 'laravel-8-new-features',
        'content' => '<p>Laravel 8 带来了许多令人兴奋的新特性，包括...</p><p>本文将详细介绍这些新特性，帮助你更好地使用 Laravel 8。</p>',
        'excerpt' => 'Laravel 8 带来了许多令人兴奋的新特性，本文将详细介绍这些新特性。',
        'category_id' => $categoryIds[0],
        'tags' => [0, 1],
        'status' => 1,
    ],
    [
        'title' => 'Vue 3 组合式 API 入门',
        'slug' => 'vue-3-composition-api-intro',
        'content' => '<p>Vue 3 引入了组合式 API，这是一种全新的编写组件逻辑的方式。</p><p>本文将带你快速入门组合式 API。</p>',
        'excerpt' => 'Vue 3 引入了组合式 API，本文将带你快速入门。',
        'category_id' => $categoryIds[0],
        'tags' => [2, 3],
        'status' => 1,
    ],
    [
        'title' => 'MySQL 性能优化技巧',
        'slug' => 'mysql-performance-optimization',
        'content' => '<p>MySQL 是最流行的关系型数据库之一，掌握性能优化技巧非常重要。</p><p>本文分享一些实用的 MySQL 性能优化技巧。</p>',
        'excerpt' => '分享一些实用的 MySQL 性能优化技巧。',
        'category_id' => $categoryIds[0],
        'tags' => [4, 8],
        'status' => 1,
    ],
    [
        'title' => 'Redis 在项目中的应用',
        'slug' => 'redis-application-in-projects',
        'content' => '<p>Redis 是一个高性能的键值对数据库，在项目中有着广泛的应用。</p><p>本文将介绍 Redis 在实际项目中的应用场景。</p>',
        'excerpt' => '介绍 Redis 在实际项目中的应用场景。',
        'category_id' => $categoryIds[0],
        'tags' => [5, 8],
        'status' => 1,
    ],
    [
        'title' => '前端开发最佳实践',
        'slug' => 'frontend-development-best-practices',
        'content' => '<p>前端开发领域发展迅速，掌握最佳实践非常重要。</p><p>本文总结了一些前端开发的最佳实践。</p>',
        'excerpt' => '总结了一些前端开发的最佳实践。',
        'category_id' => $categoryIds[0],
        'tags' => [6, 3],
        'status' => 1,
    ],
    [
        'title' => '后端架构设计思路',
        'slug' => 'backend-architecture-design',
        'content' => '<p>良好的架构设计是项目成功的关键。</p><p>本文分享一些后端架构设计的思路和经验。</p>',
        'excerpt' => '分享一些后端架构设计的思路和经验。',
        'category_id' => $categoryIds[0],
        'tags' => [7, 9],
        'status' => 1,
    ],
    [
        'title' => '我的编程之路',
        'slug' => 'my-programming-journey',
        'content' => '<p>回顾我的编程学习历程，分享一些心得体会。</p><p>希望能给初学者一些启发和帮助。</p>',
        'excerpt' => '回顾我的编程学习历程，分享心得体会。',
        'category_id' => $categoryIds[1],
        'tags' => [0, 1],
        'status' => 1,
    ],
    [
        'title' => '工作与生活的平衡',
        'slug' => 'work-life-balance',
        'content' => '<p>在快节奏的现代生活中，如何平衡工作和生活是一个重要课题。</p><p>本文分享一些个人的经验和思考。</p>',
        'excerpt' => '分享如何平衡工作和生活的经验。',
        'category_id' => $categoryIds[1],
        'tags' => [],
        'status' => 1,
    ],
    [
        'title' => '读书笔记：代码整洁之道',
        'slug' => 'book-notes-clean-code',
        'content' => '<p>《代码整洁之道》是一本经典的技术书籍。</p><p>本文是我的读书笔记和心得体会。</p>',
        'excerpt' => '《代码整洁之道》读书笔记。',
        'category_id' => $categoryIds[1],
        'tags' => [9],
        'status' => 1,
    ],
    [
        'title' => '新产品发布：智能办公系统',
        'slug' => 'new-product-smart-office-system',
        'content' => '<p>我们很高兴地宣布，我们的新产品智能办公系统正式上线了。</p><p>本文将介绍产品的核心功能和特点。</p>',
        'excerpt' => '介绍智能办公系统的核心功能和特点。',
        'category_id' => $categoryIds[2],
        'tags' => [7, 8],
        'status' => 1,
    ],
    [
        'title' => '云服务产品对比分析',
        'slug' => 'cloud-service-comparison',
        'content' => '<p>市面上有很多云服务产品，如何选择适合自己需求的呢？</p><p>本文对比分析了几款主流的云服务产品。</p>',
        'excerpt' => '对比分析几款主流的云服务产品。',
        'category_id' => $categoryIds[2],
        'tags' => [8, 9],
        'status' => 1,
    ],
    [
        'title' => '开源项目推荐',
        'slug' => 'open-source-projects-recommendation',
        'content' => '<p>开源社区有很多优秀的项目值得学习和使用。</p><p>本文推荐几个我认为非常棒的开源项目。</p>',
        'excerpt' => '推荐几个优秀的开源项目。',
        'category_id' => $categoryIds[2],
        'tags' => [1, 2],
        'status' => 1,
    ],
    [
        'title' => '2024年技术趋势展望',
        'slug' => '2024-technology-trends',
        'content' => '<p>技术发展日新月异，了解趋势很重要。</p><p>本文展望了2024年的技术发展趋势。</p>',
        'excerpt' => '展望2024年的技术发展趋势。',
        'category_id' => $categoryIds[3],
        'tags' => [0, 3, 6],
        'status' => 1,
    ],
    [
        'title' => 'AI 技术在开发中的应用',
        'slug' => 'ai-technology-in-development',
        'content' => '<p>人工智能技术正在改变软件开发的方式。</p><p>本文探讨 AI 技术在开发中的实际应用。</p>',
        'excerpt' => '探讨 AI 技术在开发中的实际应用。',
        'category_id' => $categoryIds[3],
        'tags' => [7, 9],
        'status' => 1,
    ],
    [
        'title' => '微服务架构实践',
        'slug' => 'microservices-architecture-practice',
        'content' => '<p>微服务架构是当前流行的架构模式。</p><p>本文分享微服务架构的实践经验。</p>',
        'excerpt' => '分享微服务架构的实践经验。',
        'category_id' => $categoryIds[3],
        'tags' => [9, 7],
        'status' => 1,
    ],
    [
        'title' => 'Laravel 快速入门教程',
        'slug' => 'laravel-quick-start-tutorial',
        'content' => '<p>本教程将带你从零开始学习 Laravel 框架。</p><p>适合 Laravel 初学者阅读。</p>',
        'excerpt' => '适合 Laravel 初学者的快速入门教程。',
        'category_id' => $categoryIds[4],
        'tags' => [0, 1],
        'status' => 1,
    ],
    [
        'title' => 'Vue 3 项目实战指南',
        'slug' => 'vue-3-project-practical-guide',
        'content' => '<p>通过一个实际项目来学习 Vue 3 的使用。</p><p>本指南将详细介绍项目开发的各个环节。</p>',
        'excerpt' => '通过实际项目学习 Vue 3 的使用。',
        'category_id' => $categoryIds[4],
        'tags' => [2, 6],
        'status' => 1,
    ],
    [
        'title' => '数据库设计规范',
        'slug' => 'database-design-standards',
        'content' => '<p>良好的数据库设计是系统稳定运行的基础。</p><p>本文介绍数据库设计的规范和最佳实践。</p>',
        'excerpt' => '介绍数据库设计的规范和最佳实践。',
        'category_id' => $categoryIds[4],
        'tags' => [4, 8],
        'status' => 1,
    ],
    [
        'title' => 'RESTful API 设计指南',
        'slug' => 'restful-api-design-guide',
        'content' => '<p>RESTful API 是当前主流的 API 设计风格。</p><p>本文介绍 RESTful API 的设计原则和最佳实践。</p>',
        'excerpt' => '介绍 RESTful API 的设计原则和最佳实践。',
        'category_id' => $categoryIds[4],
        'tags' => [7, 9],
        'status' => 1,
    ],
    [
        'title' => 'Docker 容器化部署实践',
        'slug' => 'docker-containerization-deployment',
        'content' => '<p>Docker 是一种流行的容器化技术，可以简化应用的部署和管理。</p><p>本文介绍 Docker 在实际项目中的应用实践。</p>',
        'excerpt' => '介绍 Docker 在实际项目中的应用实践。',
        'category_id' => $categoryIds[0],
        'tags' => [7, 8],
        'status' => 1,
    ],
];

$createdCount = 0;
foreach ($articles as $articleData) {
    // 检查文章是否已存在
    $existingArticle = Article::where('title', $articleData['title'])->first();
    if ($existingArticle) {
        echo "文章已存在: {$articleData['title']}\n";
        continue;
    }
    
    // 创建文章
    $article = Article::create([
        'title' => $articleData['title'],
        'slug' => $articleData['slug'],
        'content' => $articleData['content'],
        'summary' => $articleData['excerpt'],
        'cover_image' => '',
        'category_id' => $articleData['category_id'],
        'author_id' => $admin->id,
        'status' => $articleData['status'],
        'published_at' => now(),
    ]);
    
    // 关联标签
    if (!empty($articleData['tags'])) {
        $articleTagIds = [];
        foreach ($articleData['tags'] as $tagIndex) {
            if (isset($tagIds[$tagIndex])) {
                $articleTagIds[] = $tagIds[$tagIndex];
            }
        }
        if (!empty($articleTagIds)) {
            $article->tags()->attach($articleTagIds);
        }
    }
    
    $createdCount++;
    echo "创建文章: {$articleData['title']} (ID: {$article->id})\n";
}

echo "\n=== 数据填充完成 ===\n";
echo "创建分类数量: " . count($categoryIds) . "\n";
echo "创建标签数量: " . count($tagIds) . "\n";
echo "创建文章数量: {$createdCount}\n";
