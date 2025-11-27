<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfInstance;

/**
 * Servicio para generación de PDFs
 * Centraliza la configuración de DomPDF y elimina código duplicado
 */
class PdfService
{
    /**
     * Configuración por defecto para todos los PDFs
     */
    private const DEFAULT_OPTIONS = [
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled'      => false,
        'dpi'                  => 96,
        'defaultFont'          => 'DejaVu Sans',
    ];
    
    /**
     * Genera un PDF con la configuración estándar
     * 
     * @param string $view Vista Blade a renderizar
     * @param array $data Datos para la vista
     * @param string $paper Tamaño de papel (A4, Letter, etc)
     * @param string $orientation Orientación (portrait, landscape)
     * @return PdfInstance
     */
    public function generate(
        string $view, 
        array $data, 
        string $paper = 'A4', 
        string $orientation = 'portrait'
    ): PdfInstance {
        // Configurar límites de ejecución
        $this->configurePhpLimits();
        
        // Preparar opciones
        $options = $this->prepareOptions();
        
        // Generar PDF
        $pdf = Pdf::setOptions($options)
            ->loadView($view, $data)
            ->setPaper($paper, $orientation);
        
        return $pdf;
    }
    
    /**
     * Genera y descarga un PDF
     * 
     * @param string $view Vista Blade a renderizar
     * @param array $data Datos para la vista
     * @param string $filename Nombre del archivo a descargar
     * @param string $paper Tamaño de papel
     * @param string $orientation Orientación
     * @return \Illuminate\Http\Response
     */
    public function download(
        string $view, 
        array $data, 
        string $filename, 
        string $paper = 'A4', 
        string $orientation = 'portrait'
    ) {
        $pdf = $this->generate($view, $data, $paper, $orientation);
        return $pdf->download($filename);
    }
    
    /**
     * Genera y muestra un PDF en el navegador
     * 
     * @param string $view Vista Blade a renderizar
     * @param array $data Datos para la vista
     * @param string $paper Tamaño de papel
     * @param string $orientation Orientación
     * @return \Illuminate\Http\Response
     */
    public function stream(
        string $view, 
        array $data, 
        string $paper = 'A4', 
        string $orientation = 'portrait'
    ) {
        $pdf = $this->generate($view, $data, $paper, $orientation);
        return $pdf->stream();
    }
    
    /**
     * Configura límites de PHP para generación de PDFs
     */
    private function configurePhpLimits(): void
    {
        @ini_set('max_execution_time', '120');
        @ini_set('memory_limit', '256M');
    }
    
    /**
     * Prepara las opciones de configuración
     */
    private function prepareOptions(): array
    {
        $options = self::DEFAULT_OPTIONS;
        $options['chroot'] = public_path();
        
        return $options;
    }
}
