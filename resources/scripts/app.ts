import alpine from 'alpinejs';

Object.assign(window, {Alpine: alpine}).Alpine.start();

/**
 * Preselect "Vēlamā nodarbība" in the contact form.
 *
 * "Pieteikties" links point to `?nodarbiba=<slug>#kontakti`. The contact
 * section carries a slug → class title map in `data-nodarbibas`; the option
 * with that title is selected. Same-page clicks are handled without reload.
 */
const preselectClass = (slug: string | null): void => {
  const section = document.querySelector<HTMLElement>('#kontakti[data-nodarbibas]');
  const select = section?.querySelector<HTMLSelectElement>('select[name="nodarbiba"]');

  if (!slug || !section || !select) {
    return;
  }

  let classes: Record<string, string> = {};

  try {
    classes = JSON.parse(section.dataset.nodarbibas ?? '{}');
  } catch {
    return;
  }

  const title = classes[slug];
  const option = Array.from(select.options).find((item) => item.value === title);

  if (option) {
    select.value = option.value;
    select.dispatchEvent(new Event('change', {bubbles: true}));
  }
};

document.addEventListener('DOMContentLoaded', () => {
  // ?nodarbiba=<slug> wins; on a class page fall back to that class.
  preselectClass(
    new URLSearchParams(window.location.search).get('nodarbiba') ??
      document.querySelector<HTMLElement>('#kontakti')?.dataset.current ??
      null,
  );

  document.addEventListener('click', (event) => {
    const link = (event.target as HTMLElement).closest<HTMLAnchorElement>('a[data-nodarbiba-link]');

    if (!link) {
      return;
    }

    const url = new URL(link.href);

    if (url.pathname !== window.location.pathname || !document.querySelector('#kontakti')) {
      return;
    }

    event.preventDefault();
    preselectClass(url.searchParams.get('nodarbiba'));
    history.replaceState(null, '', `${url.search}${url.hash}`);
    document.querySelector('#kontakti')?.scrollIntoView({behavior: 'smooth'});
  });
});

import.meta.webpackHot?.accept(console.error);
