<?php
declare(strict_types=1);

namespace App\Models;

final class Content
{
    private array $cache = [];
    private bool $reflectionsSynced = false;

    private function samples(): array
    {
        static $items;
        return $items ??= require dirname(__DIR__) . '/sample.php';
    }

    public function syncSampleReflections(): void
    {
        if ($this->reflectionsSynced || !database_ready()) {
            return;
        }
        $this->reflectionsSynced = true;

        $sampleReflections = array_values(array_filter(
            $this->samples(),
            fn (array $item): bool => ($item['type'] ?? '') === 'reflection'
        ));
        if (empty($sampleReflections)) {
            return;
        }

        try {
            $existingSlugs = array_flip(
                db()->query("SELECT slug FROM content_documents WHERE type='reflection'")->fetchAll(\PDO::FETCH_COLUMN) ?: []
            );
            $missing = array_values(array_filter(
                $sampleReflections,
                fn (array $item): bool => !isset($existingSlugs[$item['slug']])
            ));
            if (empty($missing)) {
                return;
            }

            $insert = db()->prepare(
                'INSERT IGNORE INTO content_documents(type,slug,title,draft_data,published_data,is_published,sort_order,published_at) VALUES(?,?,?,?,?,1,?,NOW())'
            );
            foreach ($missing as $sample) {
                $json = json_encode($sample['data'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                $insert->execute([
                    'reflection',
                    $sample['slug'],
                    $sample['title'],
                    $json,
                    $json,
                    $sample['sort_order'] ?? 0,
                ]);
            }
        } catch (\Throwable) {
            // Leave existing DB content intact if insert fails; published() falls back as needed.
        }
    }

    public function published(string $type): array
    {
        if (isset($this->cache[$type])) {
            return $this->cache[$type];
        }

        if (!database_ready()) {
            return $this->cache[$type] = array_values(array_filter($this->samples(), fn (array $item): bool => $item['type'] === $type));
        }

        if ($type === 'reflection') {
            $this->syncSampleReflections();
        }

        $statement = db()->prepare('SELECT id,type,slug,title,published_data AS data,is_published,sort_order FROM content_documents WHERE type=? AND is_published=1 ORDER BY sort_order,id');
        $statement->execute([$type]);
        $rows = array_map(fn (array $row): array => [...$row, 'data' => json_decode($row['data'], true)], $statement->fetchAll());
        if (empty($rows)) {
            return $this->cache[$type] = array_values(array_filter($this->samples(), fn (array $item): bool => $item['type'] === $type));
        }
        return $this->cache[$type] = $rows;
    }

    public function publishedOne(string $type, ?string $slug = null): ?array
    {
        foreach ($this->published($type) as $item) {
            if ($slug === null || $item['slug'] === $slug) return $item;
        }
        return null;
    }

    public function adminContent(): array
    {
        if (!database_ready()) return $this->samples();
        $this->syncSampleReflections();
        $rows = db()->query('SELECT id,type,slug,title,draft_data AS data,is_published,sort_order FROM content_documents ORDER BY type,sort_order,id')->fetchAll();
        return array_map(fn (array $row): array => [...$row, 'data' => json_decode($row['data'], true)], $rows);
    }

    public function layoutSettings(): array
    {
        static $cachedLayout = null;
        if ($cachedLayout !== null) return $cachedLayout;
        $default = ['resume_template'=>'classic','reflection_template'=>'academic','font_family'=>'Times New Roman','font_size'=>12,'line_height'=>1.5,'section_spacing'=>16];
        if (!database_ready()) return $cachedLayout = $default;
        return $cachedLayout = (db()->query('SELECT * FROM document_layouts WHERE id=1')->fetch() ?: $default);
    }
}
