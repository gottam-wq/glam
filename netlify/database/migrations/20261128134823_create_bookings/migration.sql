CREATE TABLE "bookings" (
	"id" serial PRIMARY KEY,
	"name" text NOT NULL,
	"phone" text NOT NULL,
	"service" text NOT NULL,
	"requested_date" date,
	"created_at" timestamp with time zone DEFAULT now() NOT NULL
);
