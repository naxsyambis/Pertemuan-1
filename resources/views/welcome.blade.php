<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background-color: #000000;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: sans-serif;
            }

            .card {
                background-color: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 40px 50px;
                width: 800px;
                min-height: 220px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .name {
                color: #ffffff;
                font-size: 16px;
                font-weight: 500;
                margin-bottom: 4px;
            }

            .nim {
                color: #888888;
                font-size: 14px;
                margin-bottom: 24px;
            }

            .btn {
                display: inline-block;
                background-color: #ffffff;
                color: #000000;
                font-size: 14px;
                font-weight: 500;
                padding: 10px 20px;
                border-radius: 6px;
                border: none;
                cursor: pointer;
                text-decoration: none;
                width: fit-content;
            }

            .btn:hover {
                background-color: #e5e5e5;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <p class="name">Friska Venunza Bayu</p>
            <p class="nim">20230140163</p>
            <a href="#" class="btn">Modul Pertemuan 1</a>
        </div>
    </body>
</html>