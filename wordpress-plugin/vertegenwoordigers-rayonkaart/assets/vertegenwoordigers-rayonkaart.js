(() => {
  const wrappers = document.querySelectorAll('.vrk-wrapper');

  wrappers.forEach((wrapper) => {
    const mapRegions = wrapper.querySelectorAll('.vrk-region');
    const cards = wrapper.querySelectorAll('[data-region-card]');

    const activateRegion = (regionId) => {
      mapRegions.forEach((region) => {
        const isActive = region.dataset.region === regionId;
        region.classList.toggle('is-active', isActive);
      });

      cards.forEach((card) => {
        const isActive = card.dataset.regionCard === regionId;
        card.classList.toggle('is-active', isActive);
      });
    };

    if (mapRegions.length > 0) {
      activateRegion(mapRegions[0].dataset.region);
    }

    mapRegions.forEach((region) => {
      region.addEventListener('click', () => {
        activateRegion(region.dataset.region);
      });

      region.setAttribute('tabindex', '0');
      region.setAttribute('role', 'button');

      region.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          activateRegion(region.dataset.region);
        }
      });
    });
  });
})();
