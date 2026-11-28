import { date, pgTable, serial, text, timestamp } from 'drizzle-orm/pg-core';

export const bookings = pgTable('bookings', {
  id: serial().primaryKey(),
  name: text().notNull(),
  phone: text().notNull(),
  service: text().notNull(),
  requestedDate: date('requested_date'),
  createdAt: timestamp('created_at', { withTimezone: true }).defaultNow().notNull(),
});
