export function PromocionHero({
    totalPromociones,
}: {
    totalPromociones: number;
}) {
    return (
        <section
            aria-labelledby="titulo-promociones"
            className="border-b border-border"
        >
            <div className="site-container flex flex-wrap items-baseline justify-between gap-x-8 gap-y-3 py-7 sm:py-10">
                <h1
                    id="titulo-promociones"
                    className="border-l-2 border-[#a18459] pl-4 font-serif text-4xl leading-tight font-medium tracking-tight sm:pl-6 sm:text-6xl"
                >
                    Promociones y paquetes
                </h1>
                {totalPromociones > 0 && (
                    <p className="text-sm font-semibold text-primary">
                        {totalPromociones}{' '}
                        {totalPromociones === 1
                            ? 'promoción vigente'
                            : 'promociones vigentes'}
                    </p>
                )}
            </div>
        </section>
    );
}

export default PromocionHero;
