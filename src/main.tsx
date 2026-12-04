import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { ArrowDown, ArrowRight, ArrowUpRight, Globe, Mail, Waves } from 'lucide-react';
import { accommodations, contactEndpoint, getBookingUrl, websiteUrl } from './site';
import './styles.css';

const logoUrl = import.meta.glob<string>('./logo.png', {
  eager: true,
  import: 'default',
  query: '?url',
})['./logo.png'];

function App() {
  return (
    <div className="page">
      <header className="site-header">
        <a className="wordmark" href="#" aria-label="Fluvial Suites, inicio">
          {logoUrl ? (
            <img className="wordmark-image" src={logoUrl} alt="" />
          ) : (
            <span>fluvial<span className="wordmark-light">suites</span></span>
          )}
        </a>
        <span className="header-note">Un lugar para desconectar.</span>
      </header>

      <main>
        <section className="intro" aria-labelledby="page-title">
          <span className="eyebrow"><span className="status-dot" /> ESTANCIAS CON CALMA</span>
          <h1 id="page-title">{logoUrl ? <img className="intro-logo" src={logoUrl} alt="Fluvial Suites" width="540" height="91" /> : 'Fluvial Suites'}</h1>
          <address className="intro-address">Camilo Henríquez 716, Valdivia</address>
          <p>Un espacio para ti. Un respiro en tu viaje.<br />Encuentra tu próxima estancia.</p>
          <a className="section-link" href="#alojamientos">Nuestros alojamientos <ArrowDown size={15} aria-hidden="true" /></a>
        </section>

        <section className="accommodations" id="alojamientos" aria-labelledby="accommodations-title">
          <div className="section-heading">
            <h2 id="accommodations-title">Cotizaciones y reservas</h2>
            <span>{accommodations.length} habitaciones</span>
          </div>
          <div className="accommodation-list">
            <a className="suite suite-primary" href="#contacto">
              <span className="suite-badge suite-badge-outline"><Mail size={21} aria-hidden="true" /></span>
              <span className="suite-name">Cotiza aquí</span>
              <span className="suite-arrow"><ArrowRight size={22} aria-hidden="true" /></span>
            </a>
            {accommodations.map((accommodation) => {
              const bookingUrl = getBookingUrl(accommodation.airbnbUrl);
              const content = (
                <>
                  <span className="suite-badge suite-badge-outline" aria-hidden="true">{accommodation.id}</span>
                  <span className="suite-info">
                    <span className="suite-name">{accommodation.name}</span>
                    <span className="suite-action">{bookingUrl ? 'Reservar en Airbnb' : 'Próximamente en Airbnb'}</span>
                  </span>
                  {bookingUrl && <span className="suite-arrow"><ArrowUpRight size={22} strokeWidth={1.5} aria-hidden="true" /></span>}
                </>
              );

              return bookingUrl ? (
                <a className="suite" href={bookingUrl} target="_blank" rel="noopener noreferrer" key={accommodation.id} aria-label={`${accommodation.name}: reservar en Airbnb (abre otra pestaña)`}>
                  {content}
                </a>
              ) : (
                <div className="suite suite-pending" key={accommodation.id}>
                  {content}
                </div>
              );
            })}
            {websiteUrl ? (
              <a className="suite" href={websiteUrl}>
                <span className="suite-badge"><Globe size={21} aria-hidden="true" /></span>
                <span className="suite-name">Página web</span>
                <span className="suite-arrow"><ArrowUpRight size={22} aria-hidden="true" /></span>
              </a>
            ) : (
              <div className="suite suite-pending">
                <span className="suite-badge"><Globe size={21} aria-hidden="true" /></span>
                <span className="suite-info"><span className="suite-name">Página web</span><span className="suite-action">Próximamente</span></span>
              </div>
            )}
          </div>
        </section>
        <section className="contact" id="contacto" aria-labelledby="contact-title" tabIndex={-1}>
          <h2 id="contact-title">Formulario de contacto</h2>
          <form className="contact-form" method="post" action={contactEndpoint ?? undefined} onSubmit={(event) => {
            if (!contactEndpoint) event.preventDefault();
          }}>
            <label>Nombre<input name="nombre" autoComplete="name" required maxLength={120} /></label>
            <label>Correo electrónico<input name="email" type="email" autoComplete="email" required maxLength={254} /></label>
            <label>Teléfono (opcional)<input name="telefono" type="tel" autoComplete="tel" maxLength={32} /></label>
            <label>Habitación (opcional)<select name="habitacion" defaultValue="">
              <option value="">Sin preferencia</option>
              {accommodations.map(({ id }) => <option key={id} value={id}>Habitación {id}</option>)}
            </select></label>
            <label>Mensaje<textarea name="mensaje" rows={4} required maxLength={1500} /></label>
            {!contactEndpoint && <p>Envío de mensajes aún no disponible.</p>}
            <button type="submit" disabled={!contactEndpoint}>Enviar mensaje</button>
          </form>
        </section>
      </main>

      <footer>
        <Waves size={24} strokeWidth={1.4} aria-hidden="true" />
        <span>Haz una pausa. Siéntete en casa.</span>
        <small>© {new Date().getFullYear()} Fluvial Suites</small>
      </footer>
    </div>
  );
}

createRoot(document.getElementById('root')!).render(<StrictMode><App /></StrictMode>);