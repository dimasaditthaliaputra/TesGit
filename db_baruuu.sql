--
-- PostgreSQL database dump
--

\restrict dxYNa2Pzmozu9NIa0TGNaQ8nxHkuMprtaMoXZg7jABIZUedH2f8YNTI3c9ZcCez

-- Dumped from database version 15.14
-- Dumped by pg_dump version 15.14

-- Started on 2025-11-26 20:51:50

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 275 (class 1255 OID 27230)
-- Name: set_presence_status(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.set_presence_status() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    masuk_record absence;
    jam_masuk TIME := '08:00';
    jam_pulang TIME := '17:00';
BEGIN
    -- ========== ABSENSI MASUK ==========
    IF NEW.typePresence = 'Masuk' THEN
        IF NEW.timePresence <= jam_masuk THEN
            NEW.statusPresence := 'TEPAT_WAKTU';
        ELSE
            NEW.statusPresence := 'Terlambat';
        END IF;

        RETURN NEW;
    END IF;

    -- ========== ABSENSI PULANG ==========
    IF NEW.typePresence = 'Pulang' THEN

        -- Validasi: harus sudah absen masuk
        SELECT * INTO masuk_record
        FROM absence
        WHERE lab_member_id = NEW.lab_member_id
          AND datePresence = NEW.datePresence
          AND typePresence = 'Masuk'
        ORDER BY id DESC
        LIMIT 1;

        IF masuk_record IS NULL THEN
            RAISE EXCEPTION 'Gagal absen pulang: belum absen masuk hari ini.';
        END IF;

        -- Penentuan status pulang
        IF NEW.timePresence >= jam_pulang THEN
            NEW.statusPresence := 'TEPAT_WAKTU';
        ELSE
            NEW.statusPresence := 'Pulang_Lebih_Awal';
        END IF;

        RETURN NEW;
    END IF;

    RETURN NEW;
END;
$$;


ALTER FUNCTION public.set_presence_status() OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 245 (class 1259 OID 27065)
-- Name: about_content; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.about_content (
    id_content integer NOT NULL,
    content_key character varying(50) NOT NULL,
    content_title character varying(150) NOT NULL,
    content_description text,
    last_updated timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.about_content OWNER TO postgres;

--
-- TOC entry 244 (class 1259 OID 27064)
-- Name: about_content_id_content_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.about_content_id_content_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.about_content_id_content_seq OWNER TO postgres;

--
-- TOC entry 3667 (class 0 OID 0)
-- Dependencies: 244
-- Name: about_content_id_content_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.about_content_id_content_seq OWNED BY public.about_content.id_content;


--
-- TOC entry 266 (class 1259 OID 27215)
-- Name: absence; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.absence (
    id integer NOT NULL,
    lab_member_id integer NOT NULL,
    datepresence date NOT NULL,
    timepresence time without time zone NOT NULL,
    typepresence character varying(20) NOT NULL,
    statuspresence character varying(20) NOT NULL,
    CONSTRAINT absence_statuspresence_check CHECK (((statuspresence)::text = ANY ((ARRAY['TEPAT_WAKTU'::character varying, 'Terlambat'::character varying, 'Pulang_Lebih_Awal'::character varying])::text[]))),
    CONSTRAINT absence_typepresence_check CHECK (((typepresence)::text = ANY ((ARRAY['Masuk'::character varying, 'Pulang'::character varying])::text[])))
);


ALTER TABLE public.absence OWNER TO postgres;

--
-- TOC entry 265 (class 1259 OID 27214)
-- Name: absence_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.absence_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.absence_id_seq OWNER TO postgres;

--
-- TOC entry 3668 (class 0 OID 0)
-- Dependencies: 265
-- Name: absence_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.absence_id_seq OWNED BY public.absence.id;


--
-- TOC entry 260 (class 1259 OID 27173)
-- Name: article_project_member; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.article_project_member (
    id integer NOT NULL,
    project_id integer,
    lab_member_id integer,
    title text NOT NULL,
    year integer
);


ALTER TABLE public.article_project_member OWNER TO postgres;

--
-- TOC entry 259 (class 1259 OID 27172)
-- Name: article_project_member_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.article_project_member_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.article_project_member_id_seq OWNER TO postgres;

--
-- TOC entry 3669 (class 0 OID 0)
-- Dependencies: 259
-- Name: article_project_member_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.article_project_member_id_seq OWNED BY public.article_project_member.id;


--
-- TOC entry 273 (class 1259 OID 27285)
-- Name: booking; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.booking (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    phone_number character varying(20) NOT NULL,
    institution character varying(150) NOT NULL,
    room_id integer NOT NULL,
    start_time timestamp without time zone NOT NULL,
    end_time timestamp without time zone NOT NULL,
    status character varying(20) NOT NULL,
    CONSTRAINT booking_status_check CHECK (((status)::text = ANY ((ARRAY['Pending'::character varying, 'Disetujui'::character varying, 'Ditolak'::character varying, 'Selesai'::character varying])::text[])))
);


ALTER TABLE public.booking OWNER TO postgres;

--
-- TOC entry 272 (class 1259 OID 27284)
-- Name: booking_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.booking_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.booking_id_seq OWNER TO postgres;

--
-- TOC entry 3670 (class 0 OID 0)
-- Dependencies: 272
-- Name: booking_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.booking_id_seq OWNED BY public.booking.id;


--
-- TOC entry 251 (class 1259 OID 27092)
-- Name: contact_us; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.contact_us (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    institution character varying(255) NOT NULL,
    email character varying(100) NOT NULL,
    phone_number character varying(20) NOT NULL,
    message text NOT NULL,
    submit_date timestamp without time zone DEFAULT now()
);


ALTER TABLE public.contact_us OWNER TO postgres;

--
-- TOC entry 250 (class 1259 OID 27091)
-- Name: contact_us_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.contact_us_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.contact_us_id_seq OWNER TO postgres;

--
-- TOC entry 3671 (class 0 OID 0)
-- Dependencies: 250
-- Name: contact_us_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.contact_us_id_seq OWNED BY public.contact_us.id;


--
-- TOC entry 271 (class 1259 OID 27267)
-- Name: detail_booking; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_booking (
    id integer NOT NULL,
    booking_id integer NOT NULL,
    item_id integer NOT NULL,
    qty integer DEFAULT 1
);


ALTER TABLE public.detail_booking OWNER TO postgres;

--
-- TOC entry 270 (class 1259 OID 27266)
-- Name: detail_booking_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_booking_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.detail_booking_id_seq OWNER TO postgres;

--
-- TOC entry 3672 (class 0 OID 0)
-- Dependencies: 270
-- Name: detail_booking_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_booking_id_seq OWNED BY public.detail_booking.id;


--
-- TOC entry 225 (class 1259 OID 26895)
-- Name: equipments; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.equipments (
    id integer NOT NULL,
    equipment_name character varying(150) NOT NULL,
    description text,
    image_name character varying(255),
    manufacture_year integer,
    condition character varying(50)
);


ALTER TABLE public.equipments OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 26894)
-- Name: equipments_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.equipments_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.equipments_id_seq OWNER TO postgres;

--
-- TOC entry 3673 (class 0 OID 0)
-- Dependencies: 224
-- Name: equipments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.equipments_id_seq OWNED BY public.equipments.id;


--
-- TOC entry 227 (class 1259 OID 26904)
-- Name: gallery; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.gallery (
    id integer NOT NULL,
    title character varying(150) NOT NULL,
    description text,
    media_type character varying(20) NOT NULL,
    media_name character varying(255) NOT NULL,
    upload_date timestamp without time zone DEFAULT now()
);


ALTER TABLE public.gallery OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 26903)
-- Name: gallery_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.gallery_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.gallery_id_seq OWNER TO postgres;

--
-- TOC entry 3674 (class 0 OID 0)
-- Dependencies: 226
-- Name: gallery_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.gallery_id_seq OWNED BY public.gallery.id;


--
-- TOC entry 243 (class 1259 OID 27039)
-- Name: institution_profile; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.institution_profile (
    id_profile integer DEFAULT 1 NOT NULL,
    lab_name character varying(150) NOT NULL,
    address_street character varying(255) NOT NULL,
    address_city character varying(100) NOT NULL,
    address_postal_code character varying(10) NOT NULL,
    phone_number character varying(20),
    email_contact character varying(100),
    operating_hours text,
    logo_image_path character varying(255),
    fk_head_of_lab_id integer
);


ALTER TABLE public.institution_profile OWNER TO postgres;

--
-- TOC entry 268 (class 1259 OID 27233)
-- Name: izin; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.izin (
    id integer NOT NULL,
    dateizin date NOT NULL,
    lab_member_id integer NOT NULL,
    typeizin character varying(20) NOT NULL,
    reasonizin text NOT NULL,
    proofizin character varying(255) NOT NULL,
    statusizin character varying(20) NOT NULL,
    CONSTRAINT izin_statusizin_check CHECK (((statusizin)::text = ANY ((ARRAY['Pending'::character varying, 'Disetujui'::character varying, 'Ditolak'::character varying])::text[]))),
    CONSTRAINT izin_typeizin_check CHECK (((typeizin)::text = ANY ((ARRAY['Sakit'::character varying, 'Izin'::character varying])::text[])))
);


ALTER TABLE public.izin OWNER TO postgres;

--
-- TOC entry 267 (class 1259 OID 27232)
-- Name: izin_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.izin_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.izin_id_seq OWNER TO postgres;

--
-- TOC entry 3675 (class 0 OID 0)
-- Dependencies: 267
-- Name: izin_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.izin_id_seq OWNED BY public.izin.id;


--
-- TOC entry 249 (class 1259 OID 27083)
-- Name: lab_facilities; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.lab_facilities (
    id_facility integer NOT NULL,
    facility_name character varying(100) NOT NULL,
    quantity integer,
    image_facility character varying(255),
    description text
);


ALTER TABLE public.lab_facilities OWNER TO postgres;

--
-- TOC entry 248 (class 1259 OID 27082)
-- Name: lab_facilities_id_facility_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.lab_facilities_id_facility_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.lab_facilities_id_facility_seq OWNER TO postgres;

--
-- TOC entry 3676 (class 0 OID 0)
-- Dependencies: 248
-- Name: lab_facilities_id_facility_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.lab_facilities_id_facility_seq OWNED BY public.lab_facilities.id_facility;


--
-- TOC entry 253 (class 1259 OID 27102)
-- Name: lab_member; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.lab_member (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    email character varying(150),
    phone character varying(20),
    profile_image character varying(255),
    join_date date DEFAULT CURRENT_DATE,
    status character varying(20) DEFAULT 'aktif'::character varying,
    user_id integer
);


ALTER TABLE public.lab_member OWNER TO postgres;

--
-- TOC entry 252 (class 1259 OID 27101)
-- Name: lab_member_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.lab_member_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.lab_member_id_seq OWNER TO postgres;

--
-- TOC entry 3677 (class 0 OID 0)
-- Dependencies: 252
-- Name: lab_member_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.lab_member_id_seq OWNED BY public.lab_member.id;


--
-- TOC entry 247 (class 1259 OID 27075)
-- Name: lab_rooms; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.lab_rooms (
    id_room integer NOT NULL,
    room_name character varying(100) NOT NULL,
    location character varying(100),
    capacity integer,
    image_room character varying(255),
    is_accessible boolean DEFAULT true
);


ALTER TABLE public.lab_rooms OWNER TO postgres;

--
-- TOC entry 246 (class 1259 OID 27074)
-- Name: lab_rooms_id_room_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.lab_rooms_id_room_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.lab_rooms_id_room_seq OWNER TO postgres;

--
-- TOC entry 3678 (class 0 OID 0)
-- Dependencies: 246
-- Name: lab_rooms_id_room_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.lab_rooms_id_room_seq OWNED BY public.lab_rooms.id_room;


--
-- TOC entry 221 (class 1259 OID 26870)
-- Name: news; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.news (
    id integer NOT NULL,
    title character varying(150) NOT NULL,
    content text NOT NULL,
    image_name character varying(255),
    publish_date timestamp without time zone,
    is_publish boolean DEFAULT false,
    created_by integer
);


ALTER TABLE public.news OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 26914)
-- Name: pilar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pilar (
    id integer NOT NULL,
    title character varying(150) NOT NULL,
    description text,
    icon_image character varying(255)
);


ALTER TABLE public.pilar OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 26885)
-- Name: products; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.products (
    id integer NOT NULL,
    product_name character varying(150) NOT NULL,
    description text,
    image_name character varying(255),
    release_date timestamp without time zone DEFAULT now(),
    product_link character varying(255)
);


ALTER TABLE public.products OWNER TO postgres;

--
-- TOC entry 255 (class 1259 OID 27118)
-- Name: projects; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.projects (
    id integer NOT NULL,
    project_title character varying(200) NOT NULL,
    category character varying(200),
    start_date timestamp without time zone,
    end_date timestamp without time zone,
    is_present boolean DEFAULT false,
    short_description text
);


ALTER TABLE public.projects OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 26923)
-- Name: staff; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    "position" character varying(150),
    email character varying(150),
    profile_image character varying(255),
    bio text,
    nip character varying(50),
    nidn character varying(50)
);


ALTER TABLE public.staff OWNER TO postgres;

--
-- TOC entry 262 (class 1259 OID 27192)
-- Name: visitors; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.visitors (
    id integer NOT NULL,
    ip_address character varying(255) NOT NULL,
    visit_date timestamp without time zone NOT NULL
);


ALTER TABLE public.visitors OWNER TO postgres;

--
-- TOC entry 274 (class 1259 OID 27297)
-- Name: mv_dashboard_stats; Type: MATERIALIZED VIEW; Schema: public; Owner: postgres
--

CREATE MATERIALIZED VIEW public.mv_dashboard_stats AS
 SELECT ( SELECT count(*) AS count
           FROM public.projects) AS total_projects,
    ( SELECT count(*) AS count
           FROM public.equipments) AS total_equipments,
    ( SELECT count(*) AS count
           FROM public.products) AS total_products,
    ( SELECT count(*) AS count
           FROM public.news) AS total_news,
    ( SELECT count(*) AS count
           FROM public.pilar) AS total_pilar,
    ( SELECT count(*) AS count
           FROM public.lab_member) AS total_lab_members,
    ( SELECT count(*) AS count
           FROM public.visitors) AS total_visits,
    ( SELECT count(*) AS count
           FROM public.staff) AS total_staff
  WITH NO DATA;


ALTER TABLE public.mv_dashboard_stats OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 26869)
-- Name: news_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.news_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.news_id_seq OWNER TO postgres;

--
-- TOC entry 3679 (class 0 OID 0)
-- Dependencies: 220
-- Name: news_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.news_id_seq OWNED BY public.news.id;


--
-- TOC entry 219 (class 1259 OID 26861)
-- Name: partner; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.partner (
    id integer NOT NULL,
    partner_name character varying(150) NOT NULL,
    partner_logo character varying(255),
    url character varying(255)
);


ALTER TABLE public.partner OWNER TO postgres;

--
-- TOC entry 218 (class 1259 OID 26860)
-- Name: partner_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.partner_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.partner_id_seq OWNER TO postgres;

--
-- TOC entry 3680 (class 0 OID 0)
-- Dependencies: 218
-- Name: partner_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.partner_id_seq OWNED BY public.partner.id;


--
-- TOC entry 228 (class 1259 OID 26913)
-- Name: pilar_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pilar_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.pilar_id_seq OWNER TO postgres;

--
-- TOC entry 3681 (class 0 OID 0)
-- Dependencies: 228
-- Name: pilar_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pilar_id_seq OWNED BY public.pilar.id;


--
-- TOC entry 222 (class 1259 OID 26884)
-- Name: products_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.products_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.products_id_seq OWNER TO postgres;

--
-- TOC entry 3682 (class 0 OID 0)
-- Dependencies: 222
-- Name: products_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.products_id_seq OWNED BY public.products.id;


--
-- TOC entry 254 (class 1259 OID 27117)
-- Name: projects_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.projects_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.projects_id_seq OWNER TO postgres;

--
-- TOC entry 3683 (class 0 OID 0)
-- Dependencies: 254
-- Name: projects_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.projects_id_seq OWNED BY public.projects.id;


--
-- TOC entry 256 (class 1259 OID 27128)
-- Name: projects_member; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.projects_member (
    project_id integer NOT NULL,
    lab_member_id integer NOT NULL
);


ALTER TABLE public.projects_member OWNER TO postgres;

--
-- TOC entry 258 (class 1259 OID 27144)
-- Name: publish_articles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.publish_articles (
    id integer NOT NULL,
    project_id integer,
    title text NOT NULL,
    year integer
);


ALTER TABLE public.publish_articles OWNER TO postgres;

--
-- TOC entry 257 (class 1259 OID 27143)
-- Name: publish_articles_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.publish_articles_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.publish_articles_id_seq OWNER TO postgres;

--
-- TOC entry 3684 (class 0 OID 0)
-- Dependencies: 257
-- Name: publish_articles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.publish_articles_id_seq OWNED BY public.publish_articles.id;


--
-- TOC entry 269 (class 1259 OID 27248)
-- Name: rekap_harian; Type: VIEW; Schema: public; Owner: postgres
--

CREATE VIEW public.rekap_harian AS
 SELECT lm.id AS lab_member_id,
    lm.name,
    COALESCE(( SELECT absence.statuspresence
           FROM public.absence
          WHERE ((absence.lab_member_id = lm.id) AND (absence.datepresence = CURRENT_DATE))
          ORDER BY absence.id DESC
         LIMIT 1), ( SELECT izin.typeizin
           FROM public.izin
          WHERE ((izin.lab_member_id = lm.id) AND (izin.dateizin = CURRENT_DATE) AND ((izin.statusizin)::text = 'Disetujui'::text))
         LIMIT 1), 'Tidak Hadir'::character varying) AS status_harian
   FROM public.lab_member lm;


ALTER TABLE public.rekap_harian OWNER TO postgres;

--
-- TOC entry 215 (class 1259 OID 26842)
-- Name: roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.roles (
    id integer NOT NULL,
    role_name character varying(100) NOT NULL
);


ALTER TABLE public.roles OWNER TO postgres;

--
-- TOC entry 214 (class 1259 OID 26841)
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.roles_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.roles_id_seq OWNER TO postgres;

--
-- TOC entry 3685 (class 0 OID 0)
-- Dependencies: 214
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- TOC entry 238 (class 1259 OID 26981)
-- Name: staff_certification; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff_certification (
    id integer NOT NULL,
    staff_id integer,
    certificate_name character varying(200),
    issuer character varying(150),
    year integer
);


ALTER TABLE public.staff_certification OWNER TO postgres;

--
-- TOC entry 237 (class 1259 OID 26980)
-- Name: staff_certification_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.staff_certification_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_certification_id_seq OWNER TO postgres;

--
-- TOC entry 3686 (class 0 OID 0)
-- Dependencies: 237
-- Name: staff_certification_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.staff_certification_id_seq OWNED BY public.staff_certification.id;


--
-- TOC entry 240 (class 1259 OID 27006)
-- Name: staff_course; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff_course (
    id integer NOT NULL,
    staff_id integer,
    semester character varying(20),
    course_name character varying(200)
);


ALTER TABLE public.staff_course OWNER TO postgres;

--
-- TOC entry 239 (class 1259 OID 27005)
-- Name: staff_course_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.staff_course_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_course_id_seq OWNER TO postgres;

--
-- TOC entry 3687 (class 0 OID 0)
-- Dependencies: 239
-- Name: staff_course_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.staff_course_id_seq OWNED BY public.staff_course.id;


--
-- TOC entry 236 (class 1259 OID 26969)
-- Name: staff_education; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff_education (
    id integer NOT NULL,
    staff_id integer,
    degree character varying(50),
    major character varying(150),
    institution character varying(200),
    year_start integer,
    year_end integer
);


ALTER TABLE public.staff_education OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 26968)
-- Name: staff_education_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.staff_education_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_education_id_seq OWNER TO postgres;

--
-- TOC entry 3688 (class 0 OID 0)
-- Dependencies: 235
-- Name: staff_education_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.staff_education_id_seq OWNED BY public.staff_education.id;


--
-- TOC entry 230 (class 1259 OID 26922)
-- Name: staff_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.staff_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_id_seq OWNER TO postgres;

--
-- TOC entry 3689 (class 0 OID 0)
-- Dependencies: 230
-- Name: staff_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.staff_id_seq OWNED BY public.staff.id;


--
-- TOC entry 234 (class 1259 OID 26953)
-- Name: staff_pilars; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff_pilars (
    staff_id integer NOT NULL,
    pilar_id integer NOT NULL
);


ALTER TABLE public.staff_pilars OWNER TO postgres;

--
-- TOC entry 242 (class 1259 OID 27018)
-- Name: staff_publications; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff_publications (
    id integer NOT NULL,
    staff_id integer,
    title text NOT NULL,
    year integer,
    citations integer,
    url text
);


ALTER TABLE public.staff_publications OWNER TO postgres;

--
-- TOC entry 241 (class 1259 OID 27017)
-- Name: staff_publications_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.staff_publications_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_publications_id_seq OWNER TO postgres;

--
-- TOC entry 3690 (class 0 OID 0)
-- Dependencies: 241
-- Name: staff_publications_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.staff_publications_id_seq OWNED BY public.staff_publications.id;


--
-- TOC entry 233 (class 1259 OID 26932)
-- Name: staff_social_media; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff_social_media (
    id integer NOT NULL,
    staff_id integer,
    platform character varying(50),
    url character varying(255)
);


ALTER TABLE public.staff_social_media OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 26931)
-- Name: staff_social_media_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.staff_social_media_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_social_media_id_seq OWNER TO postgres;

--
-- TOC entry 3691 (class 0 OID 0)
-- Dependencies: 232
-- Name: staff_social_media_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.staff_social_media_id_seq OWNED BY public.staff_social_media.id;


--
-- TOC entry 217 (class 1259 OID 26849)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id integer NOT NULL,
    username character varying(100) NOT NULL,
    password character varying(100) NOT NULL,
    role_id integer
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 216 (class 1259 OID 26848)
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_id_seq OWNER TO postgres;

--
-- TOC entry 3692 (class 0 OID 0)
-- Dependencies: 216
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- TOC entry 261 (class 1259 OID 27191)
-- Name: visitors_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.visitors_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.visitors_id_seq OWNER TO postgres;

--
-- TOC entry 3693 (class 0 OID 0)
-- Dependencies: 261
-- Name: visitors_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.visitors_id_seq OWNED BY public.visitors.id;


--
-- TOC entry 264 (class 1259 OID 27206)
-- Name: youtube_links; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.youtube_links (
    id integer NOT NULL,
    title character varying(255) NOT NULL,
    description text,
    embed_code character varying(50)
);


ALTER TABLE public.youtube_links OWNER TO postgres;

--
-- TOC entry 263 (class 1259 OID 27205)
-- Name: youtube_links_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.youtube_links_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.youtube_links_id_seq OWNER TO postgres;

--
-- TOC entry 3694 (class 0 OID 0)
-- Dependencies: 263
-- Name: youtube_links_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.youtube_links_id_seq OWNED BY public.youtube_links.id;


--
-- TOC entry 3347 (class 2604 OID 27068)
-- Name: about_content id_content; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.about_content ALTER COLUMN id_content SET DEFAULT nextval('public.about_content_id_content_seq'::regclass);


--
-- TOC entry 3363 (class 2604 OID 27218)
-- Name: absence id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.absence ALTER COLUMN id SET DEFAULT nextval('public.absence_id_seq'::regclass);


--
-- TOC entry 3360 (class 2604 OID 27176)
-- Name: article_project_member id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.article_project_member ALTER COLUMN id SET DEFAULT nextval('public.article_project_member_id_seq'::regclass);


--
-- TOC entry 3367 (class 2604 OID 27288)
-- Name: booking id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.booking ALTER COLUMN id SET DEFAULT nextval('public.booking_id_seq'::regclass);


--
-- TOC entry 3352 (class 2604 OID 27095)
-- Name: contact_us id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.contact_us ALTER COLUMN id SET DEFAULT nextval('public.contact_us_id_seq'::regclass);


--
-- TOC entry 3365 (class 2604 OID 27270)
-- Name: detail_booking id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_booking ALTER COLUMN id SET DEFAULT nextval('public.detail_booking_id_seq'::regclass);


--
-- TOC entry 3336 (class 2604 OID 26898)
-- Name: equipments id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipments ALTER COLUMN id SET DEFAULT nextval('public.equipments_id_seq'::regclass);


--
-- TOC entry 3337 (class 2604 OID 26907)
-- Name: gallery id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.gallery ALTER COLUMN id SET DEFAULT nextval('public.gallery_id_seq'::regclass);


--
-- TOC entry 3364 (class 2604 OID 27236)
-- Name: izin id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.izin ALTER COLUMN id SET DEFAULT nextval('public.izin_id_seq'::regclass);


--
-- TOC entry 3351 (class 2604 OID 27086)
-- Name: lab_facilities id_facility; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_facilities ALTER COLUMN id_facility SET DEFAULT nextval('public.lab_facilities_id_facility_seq'::regclass);


--
-- TOC entry 3354 (class 2604 OID 27105)
-- Name: lab_member id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_member ALTER COLUMN id SET DEFAULT nextval('public.lab_member_id_seq'::regclass);


--
-- TOC entry 3349 (class 2604 OID 27078)
-- Name: lab_rooms id_room; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_rooms ALTER COLUMN id_room SET DEFAULT nextval('public.lab_rooms_id_room_seq'::regclass);


--
-- TOC entry 3332 (class 2604 OID 26873)
-- Name: news id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.news ALTER COLUMN id SET DEFAULT nextval('public.news_id_seq'::regclass);


--
-- TOC entry 3331 (class 2604 OID 26864)
-- Name: partner id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partner ALTER COLUMN id SET DEFAULT nextval('public.partner_id_seq'::regclass);


--
-- TOC entry 3339 (class 2604 OID 26917)
-- Name: pilar id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pilar ALTER COLUMN id SET DEFAULT nextval('public.pilar_id_seq'::regclass);


--
-- TOC entry 3334 (class 2604 OID 26888)
-- Name: products id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.products ALTER COLUMN id SET DEFAULT nextval('public.products_id_seq'::regclass);


--
-- TOC entry 3357 (class 2604 OID 27121)
-- Name: projects id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.projects ALTER COLUMN id SET DEFAULT nextval('public.projects_id_seq'::regclass);


--
-- TOC entry 3359 (class 2604 OID 27147)
-- Name: publish_articles id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.publish_articles ALTER COLUMN id SET DEFAULT nextval('public.publish_articles_id_seq'::regclass);


--
-- TOC entry 3329 (class 2604 OID 26845)
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- TOC entry 3340 (class 2604 OID 26926)
-- Name: staff id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff ALTER COLUMN id SET DEFAULT nextval('public.staff_id_seq'::regclass);


--
-- TOC entry 3343 (class 2604 OID 26984)
-- Name: staff_certification id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_certification ALTER COLUMN id SET DEFAULT nextval('public.staff_certification_id_seq'::regclass);


--
-- TOC entry 3344 (class 2604 OID 27009)
-- Name: staff_course id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_course ALTER COLUMN id SET DEFAULT nextval('public.staff_course_id_seq'::regclass);


--
-- TOC entry 3342 (class 2604 OID 26972)
-- Name: staff_education id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_education ALTER COLUMN id SET DEFAULT nextval('public.staff_education_id_seq'::regclass);


--
-- TOC entry 3345 (class 2604 OID 27021)
-- Name: staff_publications id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_publications ALTER COLUMN id SET DEFAULT nextval('public.staff_publications_id_seq'::regclass);


--
-- TOC entry 3341 (class 2604 OID 26935)
-- Name: staff_social_media id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_social_media ALTER COLUMN id SET DEFAULT nextval('public.staff_social_media_id_seq'::regclass);


--
-- TOC entry 3330 (class 2604 OID 26852)
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- TOC entry 3361 (class 2604 OID 27195)
-- Name: visitors id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.visitors ALTER COLUMN id SET DEFAULT nextval('public.visitors_id_seq'::regclass);


--
-- TOC entry 3362 (class 2604 OID 27209)
-- Name: youtube_links id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.youtube_links ALTER COLUMN id SET DEFAULT nextval('public.youtube_links_id_seq'::regclass);


--
-- TOC entry 3633 (class 0 OID 27065)
-- Dependencies: 245
-- Data for Name: about_content; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.about_content (id_content, content_key, content_title, content_description, last_updated) FROM stdin;
1	description profile	Profil Laboratorium	Laboratorium Sistem Informasi merupakan salah satu laboratorium yang berperan penting dalam mendukung kegiatan praktikum, penelitian, dan pengembangan sistem informasi terapan. Laboratorium ini memiliki fokus riset di bidang Technology-Enhanced Learning, Learning Engineering, dan Learning Analytics. Tidak hanya untuk mendukung kegiatan akademik mahasiswa, tetapi juga sebagai pusat riset dan inovasi di bidang sistem informasi yang dapat diaplikasikan pada berbagai sektor, mulai dari pendidikan, bisnis, hingga industri.	2025-11-24 19:25:02.633456
2	vision	Visi Laboratorium	Menjadi laboratorium unggulan yang menghasilkan solusi Sistem Informasi terapan untuk kebutuhan pendidikan, bisnis, dan industri.	2025-11-24 19:25:02.633456
3	mission	Poin Misi 1	Mendukung kegiatan praktikum dan riset mahasiswa.	2025-11-24 19:25:02.633456
4	mission	Poin Misi 2	Mendukung kegiatan penelitian dan pengembangan sistem informasi.	2025-11-24 19:25:02.633456
5	mission	Poin Misi 3	Mendukung kegiatan inovasi dan pengembangan sistem informasi.	2025-11-24 19:25:02.633456
\.


--
-- TOC entry 3654 (class 0 OID 27215)
-- Dependencies: 266
-- Data for Name: absence; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.absence (id, lab_member_id, datepresence, timepresence, typepresence, statuspresence) FROM stdin;
1	1	2023-09-25	09:00:00	Masuk	Terlambat
2	1	2023-09-25	18:00:00	Pulang	TEPAT_WAKTU
3	2	2023-09-25	09:00:00	Masuk	Terlambat
4	2	2023-09-25	18:00:00	Pulang	TEPAT_WAKTU
5	3	2023-09-25	09:00:00	Masuk	Terlambat
6	3	2023-09-25	18:00:00	Pulang	TEPAT_WAKTU
\.


--
-- TOC entry 3648 (class 0 OID 27173)
-- Dependencies: 260
-- Data for Name: article_project_member; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.article_project_member (id, project_id, lab_member_id, title, year) FROM stdin;
1	1	1	Enhancing EFL Reading Comprehension via an AI-Chatbot-Guided Toulmin Mapping in Viat-Map	2025
2	1	2	Analyzing Student Behavior in Viat-map: Steps and Time as Performance Indicators	2024
3	1	3	Gamification in Viat-Map Application to Improve Student’s Experiences and the Relation with Their Performance	2024
4	1	1	Improving Memory Retention By Using Source Connection Function In Viat-Map For English Reading Comprehension	2023
5	1	2	Experimental Comparison of Promotion Effect for EFL Reading Comprehension between Conventional Summarization and Toulmin Argument Reconstruction	2023
6	1	3	Investigating VIAT-Map from the viewpoint of Ease of Use, Perceived Usefulness, and Acceptance of IT using Technology Acceptance Model (TAM)	2023
7	2	4	Penambahan Kandidat Jawaban Untuk Konfirmasi Lanjut Pembelajaran Bahasa Inggris Dengan Qb Rec Application	2023
8	2	5	Meaningful Feedback Di Aplikasi Qb-Rec Untuk Mempertajam Pemahaman Dalam Membuat Pertanyaan Bahasa Inggris Di Subjek Reading Comprehension	2023
\.


--
-- TOC entry 3660 (class 0 OID 27285)
-- Dependencies: 273
-- Data for Name: booking; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.booking (id, name, phone_number, institution, room_id, start_time, end_time, status) FROM stdin;
1	Amanda Dealova	081234567890	Universitas A	1	2025-11-27 08:00:00	2025-11-27 10:00:00	Pending
2	Budi Santoso	082345678901	Universitas B	1	2025-11-28 13:00:00	2025-11-28 15:00:00	Disetujui
3	Citra Lestari	083456789012	Universitas C	1	2025-11-29 09:00:00	2025-11-29 11:00:00	Ditolak
\.


--
-- TOC entry 3639 (class 0 OID 27092)
-- Dependencies: 251
-- Data for Name: contact_us; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.contact_us (id, name, institution, email, phone_number, message, submit_date) FROM stdin;
1	John Doe	Tech Innovations Inc.	johndoe@example.com	081234567890	I would like to inquire about your services. Please get in touch with me for more details.	2025-11-24 19:31:34.033035
2	Jane Smith	Global Solutions	janesmith@example.com	089876543210	I am interested in your latest product and would like to learn more about it.	2025-11-24 19:31:34.033035
3	Alice Johnson	GreenTech Ltd.	alicejohnson@example.com	082345678901	I would like to schedule a demo of your software for my team.	2025-11-24 19:31:34.033035
\.


--
-- TOC entry 3658 (class 0 OID 27267)
-- Dependencies: 271
-- Data for Name: detail_booking; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detail_booking (id, booking_id, item_id, qty) FROM stdin;
7	1	1	1
8	1	2	1
9	2	2	5
10	3	2	1
11	3	1	3
\.


--
-- TOC entry 3613 (class 0 OID 26895)
-- Dependencies: 225
-- Data for Name: equipments; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.equipments (id, equipment_name, description, image_name, manufacture_year, condition) FROM stdin;
1	All-In-One EEG Electrode Cap Bundle	A comprehensive EEG electrode cap bundle that includes all necessary electrodes for EEG monitoring, providing high-quality brainwave recording.	eeg_cap_bundle_image.jpg	2023	Baru
2	All-In-One Gelfree Electrode Cap Bundle	A Gelfree EEG electrode cap bundle designed for ease of use and comfort, perfect for extended brainwave monitoring without the use of conductive gel.	gelfree_cap_bundle_image.jpg	2023	Baru
\.


--
-- TOC entry 3615 (class 0 OID 26904)
-- Dependencies: 227
-- Data for Name: gallery; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.gallery (id, title, description, media_type, media_name, upload_date) FROM stdin;
1	Sunset Over the Ocean	A breathtaking view of the sunset over the ocean captured on a calm evening.	photo	sunset_ocean.jpg	2025-11-24 18:43:02.23222
2	Wildlife Documentary	A short documentary video showcasing the beauty of wildlife in the jungle.	video	wildlife_documentary.mp4	2025-11-24 18:43:02.23222
3	City Lights at Night	A beautiful view of the city skyline illuminated at night.	photo	city_lights_night.jpg	2025-11-24 18:43:02.23222
4	Nature Hiking Trip	A hiking trip through the mountains, showcasing beautiful natural landscapes.	video	nature_hiking_trip.mp4	2025-11-24 18:43:02.23222
\.


--
-- TOC entry 3631 (class 0 OID 27039)
-- Dependencies: 243
-- Data for Name: institution_profile; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.institution_profile (id_profile, lab_name, address_street, address_city, address_postal_code, phone_number, email_contact, operating_hours, logo_image_path, fk_head_of_lab_id) FROM stdin;
1	Laboratorium Informasi Sistem	Jl. Raya Kampus, No. 123	Malang	65141	1234567890	2H2Sg@example.com	Senin - Jumat: 8:00 - 16:00	logo-inlet.png	1
\.


--
-- TOC entry 3656 (class 0 OID 27233)
-- Dependencies: 268
-- Data for Name: izin; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.izin (id, dateizin, lab_member_id, typeizin, reasonizin, proofizin, statusizin) FROM stdin;
1	2023-09-25	1	Sakit	Sakit	Surat Sakit	Disetujui
2	2023-09-25	2	Izin	Izin	Surat Izin	Ditolak
3	2023-09-25	3	Sakit	Sakit	Surat Sakit	Pending
\.


--
-- TOC entry 3637 (class 0 OID 27083)
-- Dependencies: 249
-- Data for Name: lab_facilities; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.lab_facilities (id_facility, facility_name, quantity, image_facility, description) FROM stdin;
1	Laptop	25	laptop.jpg	Laptop yang dapat digunakan oleh mahasiswa
2	PC	10	pc.jpg	PC yang dapat digunakan oleh mahasiswa
3	Printer	5	printer.jpg	Printer yang dapat digunakan oleh mahasiswa
4	Kursi	10	kursi.jpg	Kursi yang dapat digunakan oleh mahasiswa
5	Meja	10	meja.jpg	Meja yang dapat digunakan oleh mahasiswa
\.


--
-- TOC entry 3641 (class 0 OID 27102)
-- Dependencies: 253
-- Data for Name: lab_member; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.lab_member (id, name, email, phone, profile_image, join_date, status, user_id) FROM stdin;
1	NAUFAL FALAH WAFIUDDIN	naufal@example.com	081234567890	naufal_profile.jpg	2025-11-24	aktif	6
2	ANANDA GALIH PRATIWI	ananda@example.com	081234567891	ananda_profile.jpg	2025-11-24	aktif	7
3	SALWA LABIBAH CANORA	salwa@example.com	081234567892	salwa_profile.jpg	2025-11-24	aktif	8
4	REI FANGKY PRIMANDICKA	rei@example.com	081234567893	rei_profile.jpg	2025-11-24	aktif	9
5	RIFQIE MUHAMMAD	rifqie@example.com	081234567894	rifqie_profile.jpg	2025-11-24	aktif	10
\.


--
-- TOC entry 3635 (class 0 OID 27075)
-- Dependencies: 247
-- Data for Name: lab_rooms; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.lab_rooms (id_room, room_name, location, capacity, image_room, is_accessible) FROM stdin;
1	Laboratorium InLET	Gedung Teknik Sipil, Lantai 8	25	ruang-inlet.jpg	t
\.


--
-- TOC entry 3609 (class 0 OID 26870)
-- Dependencies: 221
-- Data for Name: news; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.news (id, title, content, image_name, publish_date, is_publish, created_by) FROM stdin;
1	New Innovation in Tech	The latest breakthrough in technology has been announced by the research team at INLET.	innovation-tech-thumbnail.jpg	2025-11-24 18:14:37.527803	t	1
2	Upcoming Tech Conference	The annual tech conference will take place next month in Jakarta.	tech-conference-thumbnail.jpg	2025-11-24 18:14:41.642142	f	1
3	New Laboratory Facility Opened	INLET’s new laboratory facility was inaugurated last week with state-of-the-art equipment.	lab-facility-thumbnail.jpg	2025-11-24 18:14:45.489601	t	2
4	Research Collaboration with Universities	INLET has entered into a new research collaboration agreement with top universities in Europe.	research-collaboration-thumbnail.jpg	2025-11-24 18:14:49.728589	f	3
\.


--
-- TOC entry 3607 (class 0 OID 26861)
-- Dependencies: 219
-- Data for Name: partner; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.partner (id, partner_name, partner_logo, url) FROM stdin;
1	Hiroshima University	hiroshima_logo.png	https://www.hiroshima-u.ac.jp
2	Politeknik Negeri Malang	polinema_logo.png	https://www.polinema.ac.id
3	EduTech Research Group	edutech_logo.png	https://edutech.id
\.


--
-- TOC entry 3617 (class 0 OID 26914)
-- Dependencies: 229
-- Data for Name: pilar; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pilar (id, title, description, icon_image) FROM stdin;
1	Learning Engineering	Teknologi inti yang menopang sistem informasi dan pembelajaran. Fondasi teknis untuk membangun sistem yang scalable, aman, dan interoperable.	pilar1.png
2	Information Technology	Teknologi inti yang menopang sistem informasi dan pembelajaran. Fondasi teknis untuk membangun sistem yang scalable, aman, dan interoperable.	pilar2.png
3	Learning Technology	Teknologi inti yang menopang sistem informasi dan pembelajaran. Fondasi teknis untuk membangun sistem yang scalable, aman, dan interoperable.	pilar3.png
4	Information Engineering	Teknologi inti yang menopang sistem informasi dan pembelajaran. Fondasi teknis untuk membangun sistem yang scalable, aman, dan interoperable.	pilar4.png
\.


--
-- TOC entry 3611 (class 0 OID 26885)
-- Dependencies: 223
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.products (id, product_name, description, image_name, release_date, product_link) FROM stdin;
1	Viat Map	Viat Map is an innovative GPS-based navigation tool for travelers, offering real-time route guidance and local recommendations.	viat-map-thumbnail.jpg	2025-11-24 18:16:46.509751	https://example.com/viat-map-demo
2	Codeasy	Codeasy is an interactive platform designed to teach coding through engaging exercises and challenges, suitable for beginners.	codeasy-thumbnail.jpg	2025-11-24 18:16:46.509751	https://example.com/codeasy-repository
3	PseudoLearn Application	PseudoLearn is an educational app that uses AI to personalize learning experiences, helping students improve their skills in various subjects.	pseudo-learn-thumbnail.jpg	2025-11-24 18:16:46.509751	https://example.com/pseudolearn-app-documentation
\.


--
-- TOC entry 3643 (class 0 OID 27118)
-- Dependencies: 255
-- Data for Name: projects; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.projects (id, project_title, category, start_date, end_date, is_present, short_description) FROM stdin;
1	VIAT-MAP	Reading Comprehension Application	2021-01-01 00:00:00	\N	t	VIAT-MAP (Visual Arguments Toulmin) Application to help Reading Comprehension by using Toulmin Arguments Concept. We are trying to emphasise the logic behind a written text by adding the claim, ground and warrant following the Toulmin Argument Concept.
2	QB Rec (Question Building Reconstruction)	Reading Comprehension Application	2021-03-01 00:00:00	\N	t	Question Building Reconstruction Application to help Reading Comprehension by constructing a proper question to understanding the reading material. We are trying to emphasise the understanding by creating a proper question that can be answered from the Text
3	E-commerce Polinema	Inovasi Digital & Kewirausahaan	2025-01-01 00:00:00	\N	t	Expo Produk Inovasi 2025 yang memamerkan hasil riset dan kewirausahaan mahasiswa serta promosi kolaborasi pentahelix untuk mengembangkan ekonomi digital.
4	PERTAMINA Warehouse	Career Development & Industry Partnership	2024-09-01 00:00:00	2024-12-31 00:00:00	f	Acara rekrutmen bersama dan career talks untuk memfasilitasi mahasiswa dan alumni Polinema agar terserap di dunia kerja, khususnya di Pertamina dan perusahaan mitranya.
5	Multi Modal Learning Analytics	Education Technology & Data Science	2023-06-01 00:00:00	\N	t	Kegiatan pengumpulan dan analisis berbagai jenis data belajar (nilai, interaksi online, video, dll) untuk memahami dan meningkatkan cara mahasiswa belajar.
6	Learning Engineering	Educational Technology Research	2022-01-01 00:00:00	\N	t	Bidang studi yang menggabungkan teknologi informasi dan pendidikan untuk merancang dan mengembangkan sistem pembelajaran berbasis teknologi yang efektif.
7	EEG Signal Research	Brain-Computer Interface & Machine Learning	2023-01-01 00:00:00	\N	t	Proyek penelitian menggunakan sinyal EEG untuk mengendalikan perangkat dan mendeteksi gangguan medis seperti epilepsi menggunakan teknologi analisis sinyal dan machine learning.
8	Eye Tracking Research	Human-Computer Interaction & Learning Analytics	2023-08-01 00:00:00	\N	t	Penelitian teknologi pelacak gerakan mata untuk mempelajari bagaimana orang memproses informasi dan meningkatkan desain pembelajaran serta antarmuka pengguna.
\.


--
-- TOC entry 3644 (class 0 OID 27128)
-- Dependencies: 256
-- Data for Name: projects_member; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.projects_member (project_id, lab_member_id) FROM stdin;
1	1
1	3
2	2
2	3
3	1
4	1
4	2
4	3
5	2
5	3
6	1
6	2
6	3
7	3
8	1
\.


--
-- TOC entry 3646 (class 0 OID 27144)
-- Dependencies: 258
-- Data for Name: publish_articles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.publish_articles (id, project_id, title, year) FROM stdin;
1	1	Enhancing EFL Reading Comprehension via an AI-Chatbot-Guided Toulmin Mapping in Viat-Map	2025
2	1	Analyzing Student Behavior in Viat-map: Steps and Time as Performance Indicators	2024
3	1	Gamification in Viat-Map Application to Improve Student’s Experiences and the Relation with Their Performance	2024
4	1	Improving Memory Retention By Using Source Connection Function In Viat-Map For English Reading Comprehension	2023
5	1	Experimental Comparison of Promotion Effect for EFL Reading Comprehension between Conventional Summarization and Toulmin Argument Reconstruction	2023
6	1	Investigating VIAT-Map from the viewpoint of Ease of Use, Perceived Usefulness, and Acceptance of IT using Technology Acceptance Model (TAM)	2023
7	1	Constructing Toulmin’s Logical Structure Through Viatmap Application for Reading Comprehension of EFL Students	2022
8	1	Preliminary Analysis of Result and Log Data on Viat-map in English Reading Comprehension	2022
9	1	A Preliminary Study: Toulmin Arguments in English Reading Comprehension for English as Foreign Language Students	2021
10	1	Rancang Bangun Aplikasi Strategi Grafis (Viat-Map) Untuk Reading Comprehension Dengan Toulmin Arguments	2021
11	2	Meaningful Feedback Di Aplikasi Qb-Rec Untuk Mempertajam Pemahaman Dalam Membuat Pertanyaan Bahasa Inggris Di Subjek Reading Comprehension	2023
\.


--
-- TOC entry 3603 (class 0 OID 26842)
-- Dependencies: 215
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.roles (id, role_name) FROM stdin;
1	admin
2	lab_member
\.


--
-- TOC entry 3619 (class 0 OID 26923)
-- Dependencies: 231
-- Data for Name: staff; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff (id, name, "position", email, profile_image, bio, nip, nidn) FROM stdin;
1	Dr. Eng. Banni Satria Andoko, S. Kom., M.MSI.	Kepala Laboratorium	ando@polinema.ac.id	Banni.jpg	Head of the lab responsible for supervising projects.	NIP001	NIDN001
2	Usman Nurhasan, S.Kom., MT.	Peneliti	usmannurhasan@polinema.ac.id	Usman.jpg	Peneliti member assisting in lab operations.	NIP002	NIDN002
\.


--
-- TOC entry 3626 (class 0 OID 26981)
-- Dependencies: 238
-- Data for Name: staff_certification; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff_certification (id, staff_id, certificate_name, issuer, year) FROM stdin;
1	1	Crystal Report XI	Polinema	2015
2	1	Project Management Professional	PMI	2018
3	2	Machine Learning Specialist	Coursera	2019
4	2	Advanced Python Programming	Udemy	2020
\.


--
-- TOC entry 3628 (class 0 OID 27006)
-- Dependencies: 240
-- Data for Name: staff_course; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff_course (id, staff_id, semester, course_name) FROM stdin;
1	1	Ganjil	Pemrograman Lanjut
2	1	Genap	Manajemen Proyek TI
3	2	Ganjil	Analisis Data
4	2	Genap	Sistem Informasi
\.


--
-- TOC entry 3624 (class 0 OID 26969)
-- Dependencies: 236
-- Data for Name: staff_education; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff_education (id, staff_id, degree, major, institution, year_start, year_end) FROM stdin;
1	1	S1	Information Engineering	STMIK PPKIA Pradnya Paramita	2002	2006
2	1	S2	Manajemen Sistem Informasi	Universitas Gunadarma	2006	2009
3	1	S3	Engineering	Hiroshima University	2016	2020
4	2	S1	Sarjana Komputer	Universitas Islam Negeri Maulana Malik Ibrahim	2006	2010
5	2	S2	Magister Teknik	Universitas Brawijaya	2010	2014
\.


--
-- TOC entry 3622 (class 0 OID 26953)
-- Dependencies: 234
-- Data for Name: staff_pilars; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff_pilars (staff_id, pilar_id) FROM stdin;
1	1
1	2
1	3
2	1
2	2
2	3
\.


--
-- TOC entry 3630 (class 0 OID 27018)
-- Dependencies: 242
-- Data for Name: staff_publications; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff_publications (id, staff_id, title, year, citations, url) FROM stdin;
1	1	Optimizing Learning Analytics in Higher Education	2021	15	https://scholar.google.com/banni1
2	1	Machine Learning Applications in Education	2020	20	https://scholar.google.com/banni2
3	2	Data-Driven Approaches in E-Learning	2019	10	https://scholar.google.com/usman1
4	2	Software Engineering Best Practices	2020	12	https://scholar.google.com/usman2
\.


--
-- TOC entry 3621 (class 0 OID 26932)
-- Dependencies: 233
-- Data for Name: staff_social_media; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.staff_social_media (id, staff_id, platform, url) FROM stdin;
1	1	linkedin	https://linkedin.com/in/banni
2	1	sinta	https://sinta.kemdikbud.go.id/authors/detail?id=001
3	1	scholar	https://scholar.google.com/citations?user=banni
4	2	linkedin	https://linkedin.com/in/usman
5	2	scholar	https://scholar.google.com/citations?user=usman
6	2	web	https://usmannurhasan.polinema.ac.id
\.


--
-- TOC entry 3605 (class 0 OID 26849)
-- Dependencies: 217
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, username, password, role_id) FROM stdin;
1	admin	admin123	1
2	amandads	amandads	2
3	yolaida	yolaida	2
4	erfan	erfani	2
5	frida	syafrida	2
6	naufal	naufal	2
7	ananda	ananda	2
8	salwa	salwa	2
9	rei	rei	2
10	rifqie	rifqie	2
\.


--
-- TOC entry 3650 (class 0 OID 27192)
-- Dependencies: 262
-- Data for Name: visitors; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.visitors (id, ip_address, visit_date) FROM stdin;
1	127.0.0.1	2025-11-24 19:48:42.528985
\.


--
-- TOC entry 3652 (class 0 OID 27206)
-- Dependencies: 264
-- Data for Name: youtube_links; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.youtube_links (id, title, description, embed_code) FROM stdin;
1	Video 1	Video Profile Inlet	https://youtu.be/Fcv2-z0WXys?si=NTvXWUJHzN4MgA6U
2	Video 2	Deskripsi video 2	https://www.youtube.com/embed/video2
\.


--
-- TOC entry 3695 (class 0 OID 0)
-- Dependencies: 244
-- Name: about_content_id_content_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.about_content_id_content_seq', 5, true);


--
-- TOC entry 3696 (class 0 OID 0)
-- Dependencies: 265
-- Name: absence_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.absence_id_seq', 6, true);


--
-- TOC entry 3697 (class 0 OID 0)
-- Dependencies: 259
-- Name: article_project_member_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.article_project_member_id_seq', 8, true);


--
-- TOC entry 3698 (class 0 OID 0)
-- Dependencies: 272
-- Name: booking_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.booking_id_seq', 3, true);


--
-- TOC entry 3699 (class 0 OID 0)
-- Dependencies: 250
-- Name: contact_us_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.contact_us_id_seq', 3, true);


--
-- TOC entry 3700 (class 0 OID 0)
-- Dependencies: 270
-- Name: detail_booking_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.detail_booking_id_seq', 11, true);


--
-- TOC entry 3701 (class 0 OID 0)
-- Dependencies: 224
-- Name: equipments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.equipments_id_seq', 2, true);


--
-- TOC entry 3702 (class 0 OID 0)
-- Dependencies: 226
-- Name: gallery_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.gallery_id_seq', 4, true);


--
-- TOC entry 3703 (class 0 OID 0)
-- Dependencies: 267
-- Name: izin_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.izin_id_seq', 3, true);


--
-- TOC entry 3704 (class 0 OID 0)
-- Dependencies: 248
-- Name: lab_facilities_id_facility_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.lab_facilities_id_facility_seq', 5, true);


--
-- TOC entry 3705 (class 0 OID 0)
-- Dependencies: 252
-- Name: lab_member_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.lab_member_id_seq', 5, true);


--
-- TOC entry 3706 (class 0 OID 0)
-- Dependencies: 246
-- Name: lab_rooms_id_room_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.lab_rooms_id_room_seq', 1, true);


--
-- TOC entry 3707 (class 0 OID 0)
-- Dependencies: 220
-- Name: news_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.news_id_seq', 4, true);


--
-- TOC entry 3708 (class 0 OID 0)
-- Dependencies: 218
-- Name: partner_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.partner_id_seq', 3, true);


--
-- TOC entry 3709 (class 0 OID 0)
-- Dependencies: 228
-- Name: pilar_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pilar_id_seq', 4, true);


--
-- TOC entry 3710 (class 0 OID 0)
-- Dependencies: 222
-- Name: products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.products_id_seq', 3, true);


--
-- TOC entry 3711 (class 0 OID 0)
-- Dependencies: 254
-- Name: projects_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.projects_id_seq', 8, true);


--
-- TOC entry 3712 (class 0 OID 0)
-- Dependencies: 257
-- Name: publish_articles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.publish_articles_id_seq', 11, true);


--
-- TOC entry 3713 (class 0 OID 0)
-- Dependencies: 214
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.roles_id_seq', 2, true);


--
-- TOC entry 3714 (class 0 OID 0)
-- Dependencies: 237
-- Name: staff_certification_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.staff_certification_id_seq', 4, true);


--
-- TOC entry 3715 (class 0 OID 0)
-- Dependencies: 239
-- Name: staff_course_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.staff_course_id_seq', 4, true);


--
-- TOC entry 3716 (class 0 OID 0)
-- Dependencies: 235
-- Name: staff_education_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.staff_education_id_seq', 5, true);


--
-- TOC entry 3717 (class 0 OID 0)
-- Dependencies: 230
-- Name: staff_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.staff_id_seq', 2, true);


--
-- TOC entry 3718 (class 0 OID 0)
-- Dependencies: 241
-- Name: staff_publications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.staff_publications_id_seq', 4, true);


--
-- TOC entry 3719 (class 0 OID 0)
-- Dependencies: 232
-- Name: staff_social_media_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.staff_social_media_id_seq', 6, true);


--
-- TOC entry 3720 (class 0 OID 0)
-- Dependencies: 216
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 10, true);


--
-- TOC entry 3721 (class 0 OID 0)
-- Dependencies: 261
-- Name: visitors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.visitors_id_seq', 1, true);


--
-- TOC entry 3722 (class 0 OID 0)
-- Dependencies: 263
-- Name: youtube_links_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.youtube_links_id_seq', 2, true);


--
-- TOC entry 3406 (class 2606 OID 27073)
-- Name: about_content about_content_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.about_content
    ADD CONSTRAINT about_content_pkey PRIMARY KEY (id_content);


--
-- TOC entry 3428 (class 2606 OID 27222)
-- Name: absence absence_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.absence
    ADD CONSTRAINT absence_pkey PRIMARY KEY (id);


--
-- TOC entry 3422 (class 2606 OID 27180)
-- Name: article_project_member article_project_member_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.article_project_member
    ADD CONSTRAINT article_project_member_pkey PRIMARY KEY (id);


--
-- TOC entry 3436 (class 2606 OID 27291)
-- Name: booking booking_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.booking
    ADD CONSTRAINT booking_pkey PRIMARY KEY (id);


--
-- TOC entry 3412 (class 2606 OID 27100)
-- Name: contact_us contact_us_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.contact_us
    ADD CONSTRAINT contact_us_pkey PRIMARY KEY (id);


--
-- TOC entry 3434 (class 2606 OID 27273)
-- Name: detail_booking detail_booking_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_booking
    ADD CONSTRAINT detail_booking_pkey PRIMARY KEY (id);


--
-- TOC entry 3384 (class 2606 OID 26902)
-- Name: equipments equipments_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipments
    ADD CONSTRAINT equipments_pkey PRIMARY KEY (id);


--
-- TOC entry 3386 (class 2606 OID 26912)
-- Name: gallery gallery_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.gallery
    ADD CONSTRAINT gallery_pkey PRIMARY KEY (id);


--
-- TOC entry 3404 (class 2606 OID 27046)
-- Name: institution_profile institution_profile_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.institution_profile
    ADD CONSTRAINT institution_profile_pkey PRIMARY KEY (id_profile);


--
-- TOC entry 3432 (class 2606 OID 27242)
-- Name: izin izin_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.izin
    ADD CONSTRAINT izin_pkey PRIMARY KEY (id);


--
-- TOC entry 3410 (class 2606 OID 27090)
-- Name: lab_facilities lab_facilities_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_facilities
    ADD CONSTRAINT lab_facilities_pkey PRIMARY KEY (id_facility);


--
-- TOC entry 3414 (class 2606 OID 27111)
-- Name: lab_member lab_member_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_member
    ADD CONSTRAINT lab_member_pkey PRIMARY KEY (id);


--
-- TOC entry 3408 (class 2606 OID 27081)
-- Name: lab_rooms lab_rooms_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_rooms
    ADD CONSTRAINT lab_rooms_pkey PRIMARY KEY (id_room);


--
-- TOC entry 3380 (class 2606 OID 26878)
-- Name: news news_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.news
    ADD CONSTRAINT news_pkey PRIMARY KEY (id);


--
-- TOC entry 3378 (class 2606 OID 26868)
-- Name: partner partner_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partner
    ADD CONSTRAINT partner_pkey PRIMARY KEY (id);


--
-- TOC entry 3388 (class 2606 OID 26921)
-- Name: pilar pilar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pilar
    ADD CONSTRAINT pilar_pkey PRIMARY KEY (id);


--
-- TOC entry 3382 (class 2606 OID 26893)
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (id);


--
-- TOC entry 3418 (class 2606 OID 27132)
-- Name: projects_member projects_member_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.projects_member
    ADD CONSTRAINT projects_member_pkey PRIMARY KEY (project_id, lab_member_id);


--
-- TOC entry 3416 (class 2606 OID 27126)
-- Name: projects projects_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_pkey PRIMARY KEY (id);


--
-- TOC entry 3420 (class 2606 OID 27151)
-- Name: publish_articles publish_articles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.publish_articles
    ADD CONSTRAINT publish_articles_pkey PRIMARY KEY (id);


--
-- TOC entry 3374 (class 2606 OID 26847)
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- TOC entry 3398 (class 2606 OID 26986)
-- Name: staff_certification staff_certification_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_certification
    ADD CONSTRAINT staff_certification_pkey PRIMARY KEY (id);


--
-- TOC entry 3400 (class 2606 OID 27011)
-- Name: staff_course staff_course_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_course
    ADD CONSTRAINT staff_course_pkey PRIMARY KEY (id);


--
-- TOC entry 3396 (class 2606 OID 26974)
-- Name: staff_education staff_education_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_education
    ADD CONSTRAINT staff_education_pkey PRIMARY KEY (id);


--
-- TOC entry 3394 (class 2606 OID 26957)
-- Name: staff_pilars staff_pilars_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_pilars
    ADD CONSTRAINT staff_pilars_pkey PRIMARY KEY (staff_id, pilar_id);


--
-- TOC entry 3390 (class 2606 OID 26930)
-- Name: staff staff_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT staff_pkey PRIMARY KEY (id);


--
-- TOC entry 3402 (class 2606 OID 27025)
-- Name: staff_publications staff_publications_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_publications
    ADD CONSTRAINT staff_publications_pkey PRIMARY KEY (id);


--
-- TOC entry 3392 (class 2606 OID 26937)
-- Name: staff_social_media staff_social_media_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_social_media
    ADD CONSTRAINT staff_social_media_pkey PRIMARY KEY (id);


--
-- TOC entry 3376 (class 2606 OID 26854)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- TOC entry 3424 (class 2606 OID 27197)
-- Name: visitors visitors_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.visitors
    ADD CONSTRAINT visitors_pkey PRIMARY KEY (id);


--
-- TOC entry 3426 (class 2606 OID 27213)
-- Name: youtube_links youtube_links_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.youtube_links
    ADD CONSTRAINT youtube_links_pkey PRIMARY KEY (id);


--
-- TOC entry 3429 (class 1259 OID 27228)
-- Name: ux_absence_masuk_per_day; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX ux_absence_masuk_per_day ON public.absence USING btree (lab_member_id, datepresence) WHERE ((typepresence)::text = 'Masuk'::text);


--
-- TOC entry 3430 (class 1259 OID 27229)
-- Name: ux_absence_pulang_per_day; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX ux_absence_pulang_per_day ON public.absence USING btree (lab_member_id, datepresence) WHERE ((typepresence)::text = 'Pulang'::text);


--
-- TOC entry 3457 (class 2620 OID 27231)
-- Name: absence trg_set_presence_status; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_set_presence_status BEFORE INSERT ON public.absence FOR EACH ROW EXECUTE FUNCTION public.set_presence_status();


--
-- TOC entry 3453 (class 2606 OID 27223)
-- Name: absence absence_lab_member_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.absence
    ADD CONSTRAINT absence_lab_member_id_fkey FOREIGN KEY (lab_member_id) REFERENCES public.lab_member(id) ON DELETE CASCADE;


--
-- TOC entry 3451 (class 2606 OID 27186)
-- Name: article_project_member article_project_member_lab_member_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.article_project_member
    ADD CONSTRAINT article_project_member_lab_member_id_fkey FOREIGN KEY (lab_member_id) REFERENCES public.lab_member(id) ON DELETE CASCADE;


--
-- TOC entry 3452 (class 2606 OID 27181)
-- Name: article_project_member article_project_member_project_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.article_project_member
    ADD CONSTRAINT article_project_member_project_id_fkey FOREIGN KEY (project_id) REFERENCES public.projects(id) ON DELETE CASCADE;


--
-- TOC entry 3456 (class 2606 OID 27292)
-- Name: booking booking_room_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.booking
    ADD CONSTRAINT booking_room_id_fkey FOREIGN KEY (room_id) REFERENCES public.lab_rooms(id_room);


--
-- TOC entry 3455 (class 2606 OID 27279)
-- Name: detail_booking detail_booking_item_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_booking
    ADD CONSTRAINT detail_booking_item_id_fkey FOREIGN KEY (item_id) REFERENCES public.equipments(id);


--
-- TOC entry 3446 (class 2606 OID 27047)
-- Name: institution_profile fk_head_of_lab; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.institution_profile
    ADD CONSTRAINT fk_head_of_lab FOREIGN KEY (fk_head_of_lab_id) REFERENCES public.staff(id) ON UPDATE CASCADE;


--
-- TOC entry 3437 (class 2606 OID 26855)
-- Name: users fk_roles; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT fk_roles FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE SET NULL;


--
-- TOC entry 3438 (class 2606 OID 26879)
-- Name: news fk_users_news; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.news
    ADD CONSTRAINT fk_users_news FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 3454 (class 2606 OID 27243)
-- Name: izin izin_lab_member_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.izin
    ADD CONSTRAINT izin_lab_member_id_fkey FOREIGN KEY (lab_member_id) REFERENCES public.lab_member(id) ON DELETE CASCADE;


--
-- TOC entry 3447 (class 2606 OID 27112)
-- Name: lab_member lab_member_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lab_member
    ADD CONSTRAINT lab_member_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 3448 (class 2606 OID 27138)
-- Name: projects_member projects_member_lab_member_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.projects_member
    ADD CONSTRAINT projects_member_lab_member_id_fkey FOREIGN KEY (lab_member_id) REFERENCES public.lab_member(id) ON DELETE CASCADE;


--
-- TOC entry 3449 (class 2606 OID 27133)
-- Name: projects_member projects_member_project_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.projects_member
    ADD CONSTRAINT projects_member_project_id_fkey FOREIGN KEY (project_id) REFERENCES public.projects(id) ON DELETE CASCADE;


--
-- TOC entry 3450 (class 2606 OID 27152)
-- Name: publish_articles publish_articles_project_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.publish_articles
    ADD CONSTRAINT publish_articles_project_id_fkey FOREIGN KEY (project_id) REFERENCES public.projects(id) ON DELETE CASCADE;


--
-- TOC entry 3443 (class 2606 OID 26987)
-- Name: staff_certification staff_certification_staff_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_certification
    ADD CONSTRAINT staff_certification_staff_id_fkey FOREIGN KEY (staff_id) REFERENCES public.staff(id) ON DELETE CASCADE;


--
-- TOC entry 3444 (class 2606 OID 27012)
-- Name: staff_course staff_course_staff_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_course
    ADD CONSTRAINT staff_course_staff_id_fkey FOREIGN KEY (staff_id) REFERENCES public.staff(id) ON DELETE CASCADE;


--
-- TOC entry 3442 (class 2606 OID 26975)
-- Name: staff_education staff_education_staff_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_education
    ADD CONSTRAINT staff_education_staff_id_fkey FOREIGN KEY (staff_id) REFERENCES public.staff(id) ON DELETE CASCADE;


--
-- TOC entry 3440 (class 2606 OID 26963)
-- Name: staff_pilars staff_pilars_pilar_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_pilars
    ADD CONSTRAINT staff_pilars_pilar_id_fkey FOREIGN KEY (pilar_id) REFERENCES public.pilar(id) ON DELETE CASCADE;


--
-- TOC entry 3441 (class 2606 OID 26958)
-- Name: staff_pilars staff_pilars_staff_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_pilars
    ADD CONSTRAINT staff_pilars_staff_id_fkey FOREIGN KEY (staff_id) REFERENCES public.staff(id) ON DELETE CASCADE;


--
-- TOC entry 3445 (class 2606 OID 27026)
-- Name: staff_publications staff_publications_staff_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_publications
    ADD CONSTRAINT staff_publications_staff_id_fkey FOREIGN KEY (staff_id) REFERENCES public.staff(id) ON DELETE CASCADE;


--
-- TOC entry 3439 (class 2606 OID 26938)
-- Name: staff_social_media staff_social_media_staff_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff_social_media
    ADD CONSTRAINT staff_social_media_staff_id_fkey FOREIGN KEY (staff_id) REFERENCES public.staff(id) ON DELETE CASCADE;


--
-- TOC entry 3661 (class 0 OID 27297)
-- Dependencies: 274 3663
-- Name: mv_dashboard_stats; Type: MATERIALIZED VIEW DATA; Schema: public; Owner: postgres
--

REFRESH MATERIALIZED VIEW public.mv_dashboard_stats;


-- Completed on 2025-11-26 20:51:50

--
-- PostgreSQL database dump complete
--

\unrestrict dxYNa2Pzmozu9NIa0TGNaQ8nxHkuMprtaMoXZg7jABIZUedH2f8YNTI3c9ZcCez

