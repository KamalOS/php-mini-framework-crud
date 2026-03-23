<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Stagiaires</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="/assets/bootstrap/icons/bootstrap-icons.min.css">

    <!-- Bootstrap JS -->
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js" defer></script>

    <!-- Load Web Components -->
    <script type="module" src="/index.js"></script>
    <link rel="stylesheet" href="/components/Table.css">

    <!-- Custom CSS For Login Form -->
    <link rel="stylesheet" href="/assets/css/sign-in.css">

    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            background-color: #f5f5f5;
        }

        main {
            padding: 0 5rem;
            padding: 1rem 5rem;
        }

        /* navbar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            border: 1px solid #e7e7e7;
            background-color: #f3f3f3;
            box-shadow: 5px 0px 20px rgba(0, 0, 0, 0.2);
        }

        nav .items {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .welcome {
            font-size: 2rem;
            margin-bottom: 1em;

        }

        /* Hide notifications after 5s */

        div.notification {
            --delay: 3s;
            -moz-animation: hideNotification 0s ease-in var(--delay) forwards;
            /* Firefox */
            -webkit-animation: hideNotification 0s ease-in var(--delay) forwards;
            /* Safari and Chrome */
            -o-animation: hideNotification 0s ease-in var(--delay) forwards;
            /* Opera */
            animation: hideNotification 0s ease-in var(--delay) forwards;
            -webkit-animation-fill-mode: forwards;
            animation-fill-mode: forwards;
        }

        @keyframes hideNotification {
            to {
                display: none;
            }
        }

        @-webkit-keyframes hideNotification {
            to {
                display: none;
            }
        }
    </style>

</head>

<body>