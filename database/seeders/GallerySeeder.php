<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\Gallery\Models\Gallery;
use Botble\Gallery\Models\GalleryMeta;
use Botble\Slug\Facades\SlugHelper;
use Illuminate\Support\Arr;

class GallerySeeder extends BaseSeeder
{
    public function run(): void
    {
        $this->uploadFiles('galleries');

        Gallery::query()->truncate();
        GalleryMeta::query()->truncate();

        $galleries = [
            'Business',
            'Innovation',
            'Leadership',
            'Technology',
            'Success',
            'Entrepreneurship',
        ];

        $descriptions = [
            'Capturing the essence of corporate endeavors and entrepreneurial spirit.',
            'Showcasing breakthrough ideas, inventions, and creative solutions.',
            'Images that exemplify effective guidance and inspirational leadership.',
            'Exploring the world of cutting-edge tech and digital innovations.',
            'Moments of achievement and triumph in various business contexts.',
            'Visualizing financial strategies, investments, and economic landscapes.',
            'Highlighting strategies to engage, attract, and retain customers.',
            'Strategic planning, decision-making, and goal-oriented visuals.',
            'Images depicting expansion, progress, and business development.',
            'Celebrating the spirit of startups, innovation, and risk-taking.',
            'Efficient organization, team leadership, and operational excellence.',
        ];

        $images = [];

        foreach (range(1, 6) as $i) {
            $images[] = [
                'img' => $this->filePath("galleries/$i.png"),
                'description' => $descriptions[$i - 1] ?? Arr::random($descriptions),
            ];
        }

        foreach ($galleries as $index => $item) {
            $gallery = Gallery::query()->create([
                'user_id' => 1,
                'name' => $item,
                'description' => $descriptions[$index] ?? Arr::random($descriptions),
                'image' => $this->filePath('galleries/' . ($index + 1) . '.png'),
                'is_featured' => true,
            ]);

            SlugHelper::createSlug($gallery);

            GalleryMeta::query()->create([
                'images' => $images,
                'reference_id' => $gallery->getKey(),
                'reference_type' => Gallery::class,
            ]);
        }

        SlugHelper::createSlug($gallery);

        GalleryMeta::query()->create([
            'images' => [
                [
                    'img' => $this->filePath('galleries/1.png'),
                    'description' => 'Capturing the essence of corporate endeavors and entrepreneurial spirit in modern business environments.',
                ],
                [
                    'img' => $this->filePath('galleries/2.png'),
                    'description' => 'Showcasing breakthrough ideas, inventions, and creative solutions that drive industry innovation.',
                ],
                [
                    'img' => $this->filePath('galleries/3.png'),
                    'description' => 'Images that exemplify effective guidance and inspirational leadership in contemporary organizations.',
                ],
                [
                    'img' => $this->filePath('galleries/4.png'),
                    'description' => 'Exploring the world of cutting-edge technology and digital innovations shaping our future.',
                ],
                [
                    'img' => $this->filePath('galleries/5.png'),
                    'description' => 'Moments of achievement and triumph in various business contexts and professional settings.',
                ],
                [
                    'img' => $this->filePath('galleries/6.png'),
                    'description' => 'Visualizing financial strategies, investments, and economic landscapes for informed decision-making.',
                ],
            ],
            'reference_id' => $gallery->getKey(),
            'reference_type' => Gallery::class,
        ]);
    }
}
