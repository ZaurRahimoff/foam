<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>{{ $title }}</title>
    </head>
    <body>
        <style>
            * {
                padding: 0;
                margin: 0;
                box-sizing: border-box;
            }
            body {
                line-height: 1.5;
                font-family: Arial;
                background-color: #f7f7f7;
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
                height: 100vh;
            }
            #box {
                width: 300px;
                height: 300px;
                background-color: #fff;
                border-radius: 20px;
                box-shadow: 0px 12px 20px 0px rgba(0, 0, 0, 0.1);
                display: flex;
                justify-content: center;
                align-items: center;
            }
            #box > div {
                text-align: center;
            }
            #box > div> i {
                color: green;
                font-size: 96px;
            }
            #box > div> h1 {
                font-weight: 100;
                color: #444;
            }
        </style>
        <div id="box">
            <div>
                <i class="fa fa-check"></i>
                <h1>{{ $title }}</h1>
            </div>
        </div>
    </body>
</html>