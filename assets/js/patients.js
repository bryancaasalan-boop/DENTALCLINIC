

function calculatePatientAge(birthDate) {
    if (!birthDate) return '';

    const birthday = new Date(birthDate + 'T00:00:00');
    const today = new Date();

    let age = today.getFullYear() - birthday.getFullYear();

    const monthDifference =
        today.getMonth() - birthday.getMonth();

    if (
        monthDifference < 0 ||
        (
            monthDifference === 0 &&
            today.getDate() < birthday.getDate()
        )
    ) {
        age--;
    }

    return age >= 0 ? age : '';
}

function openPatientModal(id, mode) {
    const patient = patientData[id];

    if (!patient) return;

    const modal = document.getElementById('patientModal');
    const form = document.getElementById('patientEditForm');
    const viewOnly = mode === 'view';

    document.getElementById('patientModalTitle').textContent =
        viewOnly ? 'Patient Information' : 'Edit Patient';

    document.getElementById('editPatientId').value = patient.id;
    document.getElementById('editPatientName').value =
        patient.full_name || '';
    document.getElementById('editPatientContact').value =
        patient.contact || '';
    document.getElementById('editPatientEmail').value =
        patient.email || '';
    document.getElementById('editPatientBirthday').value =
        patient.birth_date || '';
    document.getElementById('editPatientAge').value =
        calculatePatientAge(patient.birth_date);
    document.getElementById('editPatientAddress').value =
        patient.address || '';
    document.getElementById('editPatientSex').value = patient.sex || '';
    document.getElementById('editPatientOccupation').value = patient.occupation || '';
    document.getElementById('editPatientNotes').value =
        patient.notes || '';

    form.querySelectorAll(
        'input:not([type="hidden"]), textarea'
    ).forEach(field => {
        field.readOnly = viewOnly ||
            field.id === 'editPatientAge';
    });

    document.getElementById('savePatientButton').hidden =
        viewOnly;

    modal.hidden = false;
}

function closePatientModal() {
    document.getElementById('patientModal').hidden = true;
}

document.getElementById('editPatientBirthday')
    .addEventListener('change', function () {
        document.getElementById('editPatientAge').value =
            calculatePatientAge(this.value);
    });

document.getElementById('patientModal')
    .addEventListener('click', function (event) {
        if (event.target === this) {
            closePatientModal();
        }
    });

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closePatientModal();
    }
});
