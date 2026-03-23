<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found</title>

    <style>
        * {
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            width: 100%;
            margin: 0px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(90deg, rgba(47, 54, 64, 1) 23%, rgba(24, 27, 32, 1) 100%);
        }

        .error {
            color: #fff;
            font-family: 'Righteous', cursive;
        }

        .error a {
            text-decoration: none;
            background-color: #e67e22;
            border: 2px solid #e67e22;
            color: white;
        }

        .star {
            background: grey;
            position: absolute;
            width: 5px;
            height: 5px;
            content: '';
            border-radius: 100%;
            transform: rotate(250deg);
            opacity: 0.4;
            animation-name: shimmer;
            animation-duration: 1.5s;
            animation-iteration-count: infinite;
            animation-direction: alternate;
        }

        @keyframes shimmer {
            from {
                opacity: 0;
            }

            to {
                opacity: 0.7;
            }
        }

        .star1 {
            top: 40%;
            left: 50%;
            animation-delay: 1s;
        }

        .star2 {
            top: 60%;
            left: 90%;
            animation-delay: 3s;
        }

        .star3 {
            top: 10%;
            left: 70%;
            animation-delay: 2s;
        }

        .star4 {
            top: 90%;
            left: 40%;
        }

        .star5 {
            top: 20%;
            left: 30%;
            animation-delay: 0.5s;
        }
    </style>
</head>

<body>

    <div class="star star1"></div>
    <div class="star star2"></div>
    <div class="star star3"></div>
    <div class="star star4"></div>
    <div class="star star5"></div>

    <div class="wrapper">
        <div class="error">
            <h1>404 :/</h1>
            <br>
            <h2>Hmm...</h2>
            <p>Looks like you are trying to go to some other universe...</p>
            <br>
            <a href="/">go back to home</a>
        </div>
    </div>

</body>

</html>