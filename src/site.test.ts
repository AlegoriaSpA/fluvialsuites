import { describe, expect, it } from 'vitest';
import { accommodations, getBookingUrl } from './site';

describe('enlaces de reservas', () => {
  it.each([
    'https://www.airbnb.com/rooms/123',
    'https://www.airbnb.cl/rooms/123',
    'https://www.airbnb.com.ar/rooms/123',
    'https://abnb.me/example',
  ])('acepta enlaces HTTPS de Airbnb: %s', (url) => {
    expect(getBookingUrl(url)).toBe(url);
  });

  it.each([null, '', '#', 'javascript:alert(1)', 'http://airbnb.com/rooms/123', 'https://airbnb.com.evil.test/rooms/123', 'https://fakeairbnb.com/rooms/123', 'https://user:password@airbnb.com/rooms/123'])('desactiva enlaces pendientes o no permitidos: %s', (url) => {
    expect(getBookingUrl(url)).toBeNull();
  });

  it('mantiene identificadores únicos y enlaces configurados válidos', () => {
    expect(new Set(accommodations.map(({ id }) => id)).size).toBe(accommodations.length);
    for (const accommodation of accommodations) {
      expect(accommodation.name.trim()).not.toBe('');
      if (accommodation.airbnbUrl !== null) {
        expect(getBookingUrl(accommodation.airbnbUrl)).not.toBeNull();
      }
    }
  });
});