/**
 * Obtiene el token CSRF inyectado por Laravel en el meta tag del HTML.
 * Es seguro para SSR: si no existe document (entorno de servidor), retorna ''.
 */
export const obtenerCsrfToken = (): string => {
    if (typeof document === 'undefined') {
        return '';
    }

    return (
        (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)
            ?.content || ''
    );
};

export default obtenerCsrfToken;
