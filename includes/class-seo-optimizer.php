<?php
/**
 * SEO Optimizer Class - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_SEO_Optimizer {
    
    private static ?AICGP_SEO_Optimizer $instance = null;
    
    public static function get_instance(): AICGP_SEO_Optimizer {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function analyze(string $content, string $keyword = ''): array {
        $score = 0;
        $problems = array();
        $improvements = array();
        $good_results = array();
        
        // Content length
        $length = strlen($content);
        if ($length < 300) {
            $problems[] = array('title' => 'Contenido corto', 'message' => 'El contenido debe tener al menos 300 palabras');
        } elseif ($length >= 1500) {
            $good_results[] = array('title' => 'Longitud óptima', 'message' => 'El contenido tiene buena longitud');
        }
        
        // Keyword presence
        if ($keyword && stripos($content, $keyword) !== false) {
            $good_results[] = array('title' => 'Keyword presente', 'message' => 'La palabra clave aparece en el contenido');
        }
        
        // Calculate score
        $score = count($good_results) * 25 + count($improvements) * 10 - count($problems) * 15;
        $score = max(0, min(100, $score + 50));
        
        return array(
            'score' => $score,
            'problems' => $problems,
            'improvements' => $improvements,
            'good_results' => $good_results,
        );
    }
}
