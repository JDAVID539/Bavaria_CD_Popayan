document.addEventListener('DOMContentLoaded', function() {
  console.log('DOMContentLoaded - Inicializando animaciones de pilares');
  initPilaresAnimations();
});

function initPilaresAnimations() {
  const items = document.querySelectorAll('.card-item');
  const center = document.querySelector('.circulo-center');

  console.log('Items encontrados:', items.length);
  console.log('Center encontrado:', center !== null);

  // Animar entrada de las tarjetas con stagger
  items.forEach((item, index) => {
    setTimeout(() => {
      item.classList.add('entrance');
      console.log('Agregada clase entrance al item', index);
    }, index * 150);
  });

  // Agregar animación pulse al centro
  if (center) {
    center.classList.add('pulse');
    console.log('Animación pulse agregada al centro');
  }

  // Configurar listeners para clicks en tarjetas
  setupCardClickListeners();
}

function setupCardClickListeners() {
  const cards = document.querySelectorAll('.card-item');
  console.log('Configurando click listeners en', cards.length, 'tarjetas');
  
  cards.forEach((card, index) => {
    card.addEventListener('click', function() {
      const titulo = this.getAttribute('data-titulo');
      const descripcion = this.getAttribute('data-descripcion');
      console.log('Tarjeta clickeada:', titulo);
      showPilarInfo(titulo, descripcion);
    });
  });
}

function showPilarInfo(titulo, descripcion) {
  const infoContainer = document.getElementById('pilarInfo');
  const tituloEl = document.getElementById('pilarTitulo');
  const descripcionEl = document.getElementById('pilarDescripcion');

  console.log('Mostrando info:', titulo);

  if (infoContainer && tituloEl && descripcionEl) {
    tituloEl.textContent = titulo;
    descripcionEl.textContent = descripcion;
    infoContainer.style.display = 'block';
    infoContainer.scrollIntoView({ behavior: 'smooth' });
  } else {
    console.error('Elementos no encontrados:', {
      infoContainer: infoContainer !== null,
      tituloEl: tituloEl !== null,
      descripcionEl: descripcionEl !== null
    });
  }
}

function closePilarInfo() {
  const infoContainer = document.getElementById('pilarInfo');
  if (infoContainer) {
    infoContainer.style.display = 'none';
  }
}
