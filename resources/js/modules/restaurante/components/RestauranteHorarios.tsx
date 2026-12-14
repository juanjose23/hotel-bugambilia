import { iconoTurno, PALETA_ZONAS } from '../constants';
import type { RestauranteData } from '../types';

interface PropsRestauranteHorarios {
    restaurante: RestauranteData;
}

export const RestauranteHorarios = ({
    restaurante,
}: PropsRestauranteHorarios) => {
    const horarios =
        restaurante.horarios_servicio &&
        restaurante.horarios_servicio.length > 0
            ? restaurante.horarios_servicio
            : [
                  {
                      turno: 'Desayuno',
                      horario: restaurante.horario_desayuno,
                  },
                  {
                      turno: 'Almuerzo',
                      horario: restaurante.horario_almuerzo,
                  },
                  { turno: 'Cena', horario: restaurante.horario_cena },
              ].filter((horario) => Boolean(horario.horario));

    return (
        <section
            aria-label="Horarios de Atención del Restaurante"
            className="border-b border-border bg-card/40 py-10 font-sans sm:py-12"
        >
            <div className="container mx-auto px-4 sm:px-6">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    {horarios.map((horario, index) => {
                        const paleta =
                            PALETA_ZONAS[index % PALETA_ZONAS.length];
                        const Icono = iconoTurno(horario.turno);

                        return (
                            <div
                                key={horario.turno}
                                className={`flex items-start gap-4 rounded-2xl border ${paleta.colorBorde} bg-card p-5 shadow-xs transition-all hover:bg-muted/40`}
                            >
                                <div
                                    className={`flex size-12 shrink-0 items-center justify-center rounded-xl shadow-xs ${paleta.colorBadge}`}
                                >
                                    <Icono className="size-6" />
                                </div>
                                <div>
                                    <span
                                        className={`text-[10px] font-black tracking-wider uppercase ${paleta.colorTitulo}`}
                                    >
                                        Horario
                                    </span>
                                    <h3 className="text-sm font-bold text-foreground">
                                        {horario.turno}
                                    </h3>
                                    <p className="mt-1 text-xs font-semibold text-muted-foreground">
                                        {horario.horario}
                                    </p>
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        </section>
    );
};

export default RestauranteHorarios;
