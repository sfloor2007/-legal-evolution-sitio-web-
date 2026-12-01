document.addEventListener('DOMContentLoaded', () => {
    const tipoSelect = document.getElementById('tipo_solicitud');
    const camposReunion = document.getElementById('campos_reunion');
    if (tipoSelect && camposReunion) {
        const toggleCampos = () => {
            camposReunion.style.display = (tipoSelect.value === 'reunion') ? 'grid' : 'none';
        };
        tipoSelect.addEventListener('change', toggleCampos);
        toggleCampos();
    }
});
