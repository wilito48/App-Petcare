// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function () {
  console.log('🔍 DOM loaded, searching for form...');

  // Product Form Image Preview and Label Update
  const input = document.getElementById('fotoInput');
  if (input) {
    console.log('✅ Photo input found');
    input.addEventListener('change', function (e) {
      const file = e.target.files && e.target.files[0];
      const label = e.target.nextElementSibling;

      // Update label with filename
      if (label && file) {
        label.innerHTML = '<i class="fas fa-check mr-1"></i>' + file.name;
      }

      // Preview image
      if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = (ev) => {
          const img = document.getElementById('preview-img');
          if (img) img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // Seasonal Product Toggle
  const estacionalCheckbox = document.getElementById('estacional');
  const temporadaContainer = document.getElementById('temporada-container');

  function toggleTemporada() {
    if (estacionalCheckbox && estacionalCheckbox.checked) {
      if (temporadaContainer) temporadaContainer.style.display = 'block';
    } else {
      if (temporadaContainer) temporadaContainer.style.display = 'none';
      const temporadaSelect = document.getElementById('temporada');
      if (temporadaSelect) temporadaSelect.value = '';
    }
  }

  if (estacionalCheckbox && temporadaContainer) {
    console.log('✅ Seasonal checkbox found');
    estacionalCheckbox.addEventListener('change', toggleTemporada);
    toggleTemporada();
  }

  // Find and debug form
  const form = document.querySelector('form.form');
  if (form) {
    console.log('✅ Form found!');
    console.log('Form action:', form.action);
    console.log('Form method:', form.method);

    form.addEventListener('submit', function (e) {
      console.log('🚀 Form is submitting...');
      console.log('Form data will be sent to:', form.action);
      // Don't prevent default - let it submit normally
    });
  } else {
    console.error('❌ Form with class "form" NOT found!');
    console.log('Available forms:', document.querySelectorAll('form'));
  }
});
