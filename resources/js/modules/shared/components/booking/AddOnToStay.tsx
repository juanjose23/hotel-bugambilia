import { Link } from '@inertiajs/react';
import { UtensilsCrossed, Heart, Compass, Car, Plus } from 'lucide-react';
import { Badge } from '@/modules/shared/components/ui/badge';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/modules/shared/components/ui/card';

export interface AddOnItem {
    id: string;
    category: 'restaurante' | 'spa' | 'transporte' | 'tour';
    title: string;
    subtitle: string;
    price?: string;
    details?: string;
    href: string;
    buttonText?: string;
}

export interface AddOnToStayProps {
    checkInDate?: string;
    checkOutDate?: string;
    guestCount?: number;
    title?: string;
    subtitle?: string;
    customItems?: AddOnItem[];
    className?: string;
}

export const AddOnToStay = ({
    checkInDate,
    checkOutDate,
    guestCount = 2,
    title = 'Completa tu estancia en Hotel Bugambilias',
    subtitle = 'Eleva tu experiencia reservando gastronomía, bienestar o traslados antes de tu llegada.',
    customItems,
    className = '',
}: AddOnToStayProps) => {
    const defaultItems: AddOnItem[] = [
        {
            id: 'restaurante-reserva',
            category: 'restaurante',
            title: 'Cena Gourmet en Restaurante',
            subtitle: `Mesa para ${guestCount} ${guestCount === 1 ? 'persona' : 'personas'} · Cocina nicaragüense e internacional`,
            details: checkInDate
                ? `Recomendado para tu noche de llegada (${checkInDate})`
                : 'Mesa preferencial con vista al jardín',
            href: `/restaurante/reservar?fecha=${checkInDate || ''}&comensales=${guestCount}`,
            buttonText: 'Reservar mesa',
        },
        {
            id: 'spa-masaje',
            category: 'spa',
            title: 'Sesión de Masaje Relajante & Spa',
            subtitle:
                'Tratamiento corporal antiestrés de 60 minutos con aceites botánicos',
            details: checkOutDate
                ? `Disfrútalo durante tu estancia antes del check-out (${checkOutDate})`
                : 'Cabina climatizada y aromaterapia incluida',
            href: '/servicios',
            buttonText: 'Ver tratamientos',
        },
        {
            id: 'transporte-hotel',
            category: 'transporte',
            title: 'Traslado Privado (Aeropuerto / Terminal)',
            subtitle:
                'Conductor privado, vehículo ejecutivo y bienvenida personalizada',
            details: 'Coordinación directa según tu horario de arribo',
            href: '/servicios',
            buttonText: 'Coordinar traslado',
        },
    ];

    const items = customItems || defaultItems;

    const getCategoryIcon = (category: AddOnItem['category']) => {
        switch (category) {
            case 'restaurante':
                return <UtensilsCrossed className="size-4 text-amber-500" />;
            case 'spa':
                return <Heart className="size-4 text-primary" />;
            case 'transporte':
                return <Car className="size-4 text-sky-500" />;
            default:
                return <Compass className="size-4 text-primary" />;
        }
    };

    return (
        <Card className={`backdrop-blur-md ${className}`}>
            <CardHeader className="pb-0">
                <Badge variant="secondary" className="gap-1.5">
                    <Compass className="size-3" />
                    <span>Añadir a mi estancia</span>
                </Badge>
                <CardTitle className="mt-1 font-serif text-lg sm:text-xl">
                    {title}
                </CardTitle>
                <p className="text-xs text-muted-foreground">{subtitle}</p>
            </CardHeader>

            <CardContent className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {items.map((item) => (
                    <Card
                        key={item.id}
                        className="group flex flex-col justify-between bg-background/80 p-4 shadow-none transition-colors hover:border-primary/40"
                    >
                        <div>
                            <div className="flex items-center justify-between">
                                <span className="flex size-8 items-center justify-center rounded-xl bg-muted">
                                    {getCategoryIcon(item.category)}
                                </span>
                                {item.price && (
                                    <span className="text-xs font-bold text-foreground tabular-nums">
                                        {item.price}
                                    </span>
                                )}
                            </div>

                            <h4 className="mt-3 text-xs font-bold text-foreground group-hover:text-primary">
                                {item.title}
                            </h4>
                            <p className="mt-1 text-[11px] leading-relaxed text-muted-foreground">
                                {item.subtitle}
                            </p>
                            {item.details && (
                                <p className="mt-2 text-[10px] font-medium text-muted-foreground/80">
                                    {item.details}
                                </p>
                            )}
                        </div>

                        <div className="mt-4 border-t border-border/50 pt-3">
                            <Link
                                href={item.href}
                                className={buttonVariants({
                                    variant: 'outline',
                                    size: 'sm',
                                    className:
                                        'w-full rounded-xl text-xs font-semibold hover:bg-primary hover:text-primary-foreground',
                                })}
                            >
                                <Plus className="size-3.5" />
                                <span>{item.buttonText || 'Agregar'}</span>
                            </Link>
                        </div>
                    </Card>
                ))}
            </CardContent>
        </Card>
    );
};

export default AddOnToStay;
