import type { ServicioConsultaFormData } from '../schemas/servicioConsultaSchema';

const camposError = {
    nombre: 'nombre',
    email: 'email',
    telefono: 'telefono',
    fecha_solicitada: 'fecha',
    hora_preferida: 'hora_preferida',
    personas: 'personas',
    mensaje: 'notas',
} as const;

export function mapearCampoErrorConsulta(campo: string) {
    return Object.prototype.hasOwnProperty.call(camposError, campo)
        ? camposError[campo as keyof typeof camposError]
        : 'root';
}

export function mapearDatosConsulta({
    fecha,
    notas,
    ...datos
}: ServicioConsultaFormData) {
    return { ...datos, fecha_solicitada: fecha, mensaje: notas };
}
