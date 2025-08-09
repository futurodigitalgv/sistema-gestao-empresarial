<?php

namespace App\Helpers;

class TutorialHelper
{
    /**
     * Obter todos os vídeos tutoriais
     */
    public static function getAllTutorials()
    {
        return config('tutorials.categories');
    }

    /**
     * Obter vídeos de uma categoria específica
     */
    public static function getTutorialsByCategory($category)
    {
        $tutorials = config('tutorials.categories');
        return $tutorials[$category] ?? null;
    }

    /**
     * Obter lista de categorias
     */
    public static function getCategories()
    {
        $tutorials = config('tutorials.categories');
        return array_keys($tutorials);
    }

    /**
     * Gerar URL do YouTube embed
     */
    public static function getYouTubeEmbedUrl($videoId)
    {
        return "https://www.youtube.com/embed/{$videoId}";
    }

    /**
     * Gerar URL do YouTube para visualização
     */
    public static function getYouTubeWatchUrl($videoId)
    {
        return "https://www.youtube.com/watch?v={$videoId}";
    }

    /**
     * Verificar se um vídeo existe
     */
    public static function videoExists($category, $videoId)
    {
        $tutorials = self::getTutorialsByCategory($category);
        if (!$tutorials) return false;

        foreach ($tutorials['videos'] as $video) {
            if ($video['id'] === $videoId) {
                return true;
            }
        }
        return false;
    }

    /**
     * Obter estatísticas dos tutoriais
     */
    public static function getTutorialStats()
    {
        $tutorials = self::getAllTutorials();
        $totalVideos = 0;
        $totalDuration = 0;

        foreach ($tutorials as $category) {
            $totalVideos += count($category['videos']);
            foreach ($category['videos'] as $video) {
                $duration = self::parseDuration($video['duration']);
                $totalDuration += $duration;
            }
        }

        return [
            'total_categories' => count($tutorials),
            'total_videos' => $totalVideos,
            'total_duration_minutes' => $totalDuration,
            'total_duration_formatted' => self::formatDuration($totalDuration)
        ];
    }

    /**
     * Converter duração de MM:SS para minutos
     */
    private static function parseDuration($duration)
    {
        $parts = explode(':', $duration);
        if (count($parts) === 2) {
            return (int)$parts[0] + ((int)$parts[1] / 60);
        }
        return 0;
    }

    /**
     * Formatar duração em minutos para formato legível
     */
    private static function formatDuration($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$mins}min";
        }
        return "{$mins}min";
    }
} 