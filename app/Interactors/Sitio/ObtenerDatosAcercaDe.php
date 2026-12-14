<?php

declare(strict_types=1);

namespace App\Interactors\Sitio;

use App\Support\Barcode\Support\HotelInfo;

final readonly class ObtenerDatosAcercaDe
{
    /**
     * @return array{
     *     hotelInfo: array<string, mixed>,
     *     historia: string,
     *     mision: string,
     *     vision: string,
     *     valores: list<array{id: string, titulo: string, descripcion: string, icono: string}>,
     *     equipo: list<array{id: string, nombre: string, cargo: string, descripcion?: string, imagen?: string}>,
     *     galeria: list<array{id: string, imagen: string, alt: string}>
     * }
     */
    public function ejecutar(): array
    {
        return [
            'hotelInfo' => HotelInfo::getInfo(),
            'historia' => 'Fundado con el sueño de ofrecer una experiencia de hospitalidad auténtica en Estelí, Hotel Bugambilias nace del respeto por la naturaleza y la calidez de nuestra gente. Cada rincón del hotel está inspirado en la flor que nos da nombre: vibrante, acogedora y llena de vida.',
            'mision' => 'Brindar una estancia excepcional que combine comodidad, calidez humana y atención personalizada, convirtiéndose en el refugio preferido de quienes visitan Estelí.',
            'vision' => 'Ser reconocidos como el boutique hotel más destacado del norte de Nicaragua, referente en sostenibilidad, servicio calido y experiencias memorables para nuestros huéspedes.',
            'valores' => [
                [
                    'id' => 'calidez',
                    'titulo' => 'Calidez humana',
                    'descripcion' => 'Tratamos a cada huésped como parte de nuestra familia, con atención cercana y genuina.',
                    'icono' => 'Users',
                ],
                [
                    'id' => 'excelencia',
                    'titulo' => 'Excelencia en servicio',
                    'descripcion' => 'Cada detalle cuenta. Nos esforzamos por superar las expectativas en cada estancia.',
                    'icono' => 'Award',
                ],
                [
                    'id' => 'sostenibilidad',
                    'titulo' => 'Compromiso con el entorno',
                    'descripcion' => 'Cuidamos nuestros jardines y recursos naturales para preservar la belleza de Estelí.',
                    'icono' => 'Leaf',
                ],
                [
                    'id' => 'confianza',
                    'titulo' => 'Confianza y transparencia',
                    'descripcion' => 'Reservas claras, precios honestos y comunicación abierta desde el primer contacto.',
                    'icono' => 'ShieldCheck',
                ],
            ],
            'equipo' => [
                [
                    'id' => 'direccion',
                    'nombre' => 'María Elena Rodríguez',
                    'cargo' => 'Directora General',
                    'descripcion' => 'Lidera la visión de hospitalidad del hotel con más de 15 años de experiencia.',
                    'imagen' => '/images/equipo/maria.webp',
                ],
                [
                    'id' => 'recepcion',
                    'nombre' => 'Carlos Méndez',
                    'cargo' => 'Jefe de Recepción',
                    'descripcion' => 'Se encarga de que tu llegada y estancia sean impecables desde el primer momento.',
                    'imagen' => '/images/equipo/carlos.webp',
                ],
                [
                    'id' => 'gastronomia',
                    'nombre' => 'Lucía Rojas',
                    'cargo' => 'Chef Ejecutiva',
                    'descripcion' => 'Crea los sabores del Restaurante Absoluto con ingredientes locales y técnicas contemporáneas.',
                    'imagen' => '/images/equipo/lucia.webp',
                ],
            ],
            'galeria' => [
                ['id' => 'galeria-1', 'imagen' => '/images/nosotros/lobby.webp', 'alt' => 'Lobby de Hotel Bugambilias'],
                ['id' => 'galeria-2', 'imagen' => '/images/nosotros/jardin.webp', 'alt' => 'Jardines tropicales'],
                ['id' => 'galeria-3', 'imagen' => '/images/nosotros/piscina.webp', 'alt' => 'Piscina del hotel'],
                ['id' => 'galeria-4', 'imagen' => '/images/nosotros/habitacion.webp', 'alt' => 'Habitación estándar'],
                ['id' => 'galeria-5', 'imagen' => '/images/nosotros/restaurante.webp', 'alt' => 'Restaurante Absoluto'],
                ['id' => 'galeria-6', 'imagen' => '/images/nosotros/sala-eventos.webp', 'alt' => 'Salón de eventos'],
            ],
        ];
    }
}
