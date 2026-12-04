const roomUrls: Record<'A' | 'B' | 'C' | 'D' | 'E' | 'F', string | null> = {
  A: null,
  B: null,
  C: null,
  D: null,
  E: null,
  F: null,
};

export const accommodations = Object.entries(roomUrls).map(([id, airbnbUrl]) => ({
  id,
  name: `Reserva habitación ${id}`,
  airbnbUrl,
}));

export const contactEndpoint: string | null = null;
export const websiteUrl: string | null = null;

export function getBookingUrl(value: string | null): string | null {
  if (!value) return null;

  try {
    const url = new URL(value);
    const isAirbnb = /(^|\.)airbnb\.(com|es|cl|com\.ar|com\.mx|com\.br|co\.uk)$/.test(url.hostname);
    const isShortUrl = url.hostname === 'abnb.me';
    return url.protocol === 'https:' && !url.username && !url.password && (isAirbnb || isShortUrl)
      ? url.href
      : null;
  } catch {
    return null;
  }
}