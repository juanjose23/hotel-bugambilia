import type { ServicioItem } from '../dtos';

export interface ServiciosPageProps {
    services?: ServicioItem[];
    categorias?: string[];
    categoriaMasPopular?: string | null;
    selectedCategory?: string | null;
    searchQuery?: string;
    pagination?: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number | null;
        to: number | null;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}

export interface ServicioDetalleProps {
    fechaMinima: string;
    service: ServicioItem;
    relacionados?: ServicioItem[];
}
