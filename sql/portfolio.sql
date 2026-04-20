-- Portfolio Database Schema — Marwan Bouhamid
-- Run this in phpMyAdmin or via MySQL CLI

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- Drop & recreate to ensure schema is always up-to-date
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS contacts;

CREATE TABLE IF NOT EXISTS projects (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150)  NOT NULL,
    category    VARCHAR(80)   NOT NULL,
    description TEXT          NOT NULL,
    image_url   VARCHAR(255)  NOT NULL DEFAULT '',
    grad_from   VARCHAR(40)   NOT NULL DEFAULT '#6c63ff',
    grad_to     VARCHAR(40)   NOT NULL DEFAULT '#00e5ff',
    tech_stack  VARCHAR(255)  NOT NULL,
    live_url    VARCHAR(255)  DEFAULT NULL,
    github_url  VARCHAR(255)  DEFAULT NULL,
    featured    TINYINT(1)    NOT NULL DEFAULT 0,
    sort_order  SMALLINT      NOT NULL DEFAULT 0,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contacts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120)  NOT NULL,
    email       VARCHAR(180)  NOT NULL,
    subject     VARCHAR(220)  NOT NULL,
    message     TEXT          NOT NULL,
    is_read     TINYINT(1)    NOT NULL DEFAULT 0,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Real Projects from Marwan's Resume ──────────────────────────
TRUNCATE TABLE projects;

INSERT INTO projects (title, category, description, image_url, grad_from, grad_to, tech_stack, live_url, github_url, featured, sort_order) VALUES
(
    'EduManager',
    'Full-Stack Web App',
    'A streamlined management system designed to digitize school operations, focusing on student data organization, attendance tracking, and improved administrative efficiency.',
    'assets/img/proj_edumanager.jpg',
    '#6c63ff', '#8b5cf6',
    'PHP, MySQL, HTML/CSS, JavaScript, PDO',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    1, 1
),
(
    'Blog Project',
    'Full-Stack Web App',
    'A professional digital platform for content creation and management, allowing users to easily publish and categorize articles with a focus on fast performance and user experience.',
    'assets/img/proj_blog.jpg',
    '#0ea5e9', '#06b6d4',
    'HTML, CSS, JavaScript, PHP, MySQL',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    1, 2
),
(
    'MyStore Shopping Interface',
    'Front-End',
    'A functional e-commerce front-end with dynamic product filtering, search capabilities, interactive star ratings, and seamless product browsing powered by a JSON API.',
    'assets/img/proj_mystore.jpg',
    '#f59e0b', '#ef4444',
    'HTML, CSS, JavaScript, JSON API',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    1, 3
),
(
    'Weather Lookup Tool',
    'Front-End',
    'A real-time weather dashboard that integrates the OpenWeatherMap API to display temperature, wind speed, and pressure with a live map view and beautiful animated weather cards.',
    'assets/img/proj_weather.jpg',
    '#0891b2', '#0e7490',
    'HTML, CSS, JavaScript, OpenWeatherMap API',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 4
),
(
    '"Launching Soon" Landing Page',
    'Front-End',
    'A high-contrast event countdown page featuring a custom flip-clock animation and a responsive starry-night background — crafted to build anticipation.',
    'assets/img/proj_launching.jpg',
    '#7c3aed', '#db2777',
    'HTML, CSS/SASS, JavaScript',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 5
),
(
    'Loopstudios Interactive VR',
    'Front-End',
    'A creative landing page for a VR company using advanced CSS Grid layouts and responsive design to showcase immersive digital experiences with engaging hover effects.',
    'assets/img/proj_loopstudios.jpg',
    '#1d4ed8', '#7c3aed',
    'HTML, CSS Grid, JavaScript, SASS',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 6
),
(
    'Elzero Admin Dashboard',
    'Front-End',
    'A comprehensive management panel with interactive widgets, progress bars, attendance graphs, and data visualization tools designed for administrative tracking.',
    '',
    '#059669', '#0d9488',
    'HTML, CSS, JavaScript, Chart.js',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 7
),
(
    'Bookmark Manager Promo',
    'Front-End',
    'A clean, corporate-style landing page for a browser extension featuring optimized call-to-action sections, tab interface previews, and a modern UI.',
    '',
    '#2563eb', '#0284c7',
    'HTML, CSS, JavaScript',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 8
),
(
    'Khidmati Al-Raqmiya',
    'Full-Stack Web App',
    'A professional Arabic service marketplace for connecting users with local craftsmen through searchable categories and direct WhatsApp integration for instant communication.',
    '',
    '#b45309', '#d97706',
    'PHP, MySQL, HTML, CSS, JavaScript, Arabic RTL',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 9
),
(
    'Dark Theme Calculator',
    'Front-End',
    'A sleek, modern web calculator utilizing neumorphic design principles and JavaScript logic for precise arithmetic operations — with soft shadow aesthetics.',
    '',
    '#374151', '#1f2937',
    'HTML, CSS, JavaScript, Neumorphism',
    'https://marwan-portfolio.infinityfreeapp.com/sections/home.html',
    'https://github.com',
    0, 10
);
