import type { Config } from '@netlify/server';
import { drizzle } from 'drizzle-orm/netlify-db';
import { bookings } from '../../db/schema.ts';
import bookingSettings from './booking-settings.generated.json' with { type: 'json' };

const db = drizzle();
const salonDate = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Kolkata' });
const headers = { 'Cache-Control': 'no-store' };

export const config: Config = { path: '/api/bookings' };

export default async function handleBooking(request: Request): Promise<Response> {
  const wantsJson = request.headers.get('accept')?.includes('application/json');
  const fail = (message: string, status: number, extraHeaders = {}) => wantsJson
    ? Response.json({ message }, { status, headers: { ...headers, ...extraHeaders } })
    : new Response(message, { status, headers: { ...headers, ...extraHeaders, 'Content-Type': 'text/plain; charset=utf-8' } });

  if (request.method !== 'POST') {
    return fail('Use the booking form to send a request.', 405, { Allow: 'POST' });
  }

  const origin = request.headers.get('origin');
  if (request.headers.get('sec-fetch-site') === 'cross-site' || (origin && origin !== new URL(request.url).origin)) {
    return fail('Please submit your request from the booking page.', 403);
  }

  if (request.headers.get('content-type')?.split(';', 1)[0] !== 'application/x-www-form-urlencoded') {
    return fail('Please submit your request from the booking page.', 415);
  }

  if (Number(request.headers.get('content-length')) > 4096) {
    return fail('This booking request is too long.', 413);
  }

  const body = await request.text().catch(() => null);
  if (body === null) return fail('Could not read your booking request.', 400);
  if (body.length > 4096) return fail('This booking request is too long.', 413);

  const fields = new URLSearchParams(body);
  const name = fields.get('name')?.trim() ?? '';
  const phone = fields.get('phone')?.trim() ?? '';
  const service = fields.get('service')?.trim() ?? '';
  const requestedDate = fields.get('date')?.trim() ?? '';

  if (fields.get('website')?.trim()) return fail('Could not send your request.', 400);
  if (name.length < 2 || name.length > 80 || name.includes('\0')) return fail('Please add your name.', 400);
  if (!/^[0-9+() -]{8,18}$/.test(phone) || phone.replace(/\D/g, '').length < 8) {
    return fail('Please add a valid phone number.', 400);
  }
  if (!bookingSettings.services.includes(service)) return fail('Please choose a service.', 400);

  if (requestedDate) {
    const parsedDate = new Date(`${requestedDate}T00:00:00Z`);
    if (!/^\d{4}-\d{2}-\d{2}$/.test(requestedDate) || !Number.isFinite(parsedDate.getTime()) ||
        parsedDate.toISOString().slice(0, 10) !== requestedDate) {
      return fail('Please choose a valid date.', 400);
    }
    if (requestedDate < salonDate.format(new Date())) return fail('Please choose today or a future date.', 400);
  }

  try {
    await db.insert(bookings).values({ name, phone, service, requestedDate: requestedDate || null });
  } catch {
    console.error('Could not save a booking request.');
    return fail('Could not save your request. Please try again or contact us on WhatsApp.', 503);
  }

  const when = requestedDate ? ` on ${requestedDate}` : '';
  const text = `Hi ${bookingSettings.owner}, I would like to book ${service}${when}. Name: ${name}, Phone: ${phone}.`;
  const whatsapp = `https://wa.me/${bookingSettings.whatsapp}?text=${encodeURIComponent(text)}`;

  return wantsJson
    ? Response.json({ whatsapp }, { status: 201, headers })
    : new Response(null, { status: 303, headers: { ...headers, Location: whatsapp } });
}
