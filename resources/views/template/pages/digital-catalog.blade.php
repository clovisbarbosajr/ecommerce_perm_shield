<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link href="
https://cdn.jsdelivr.net/npm/3d-flip-book@1.9.9/css/black-book-view.min.css
" rel="stylesheet">
</head>

<body>

    <div id="container"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="
                https://cdn.jsdelivr.net/npm/3d-flip-book@1.9.9/dist/flip-book.min.js
                "></script>
    <script>
        jQuery(document).ready(function() {
            jQuery("#container").flipBook({
                pages: [{
                        src: "https://img.freepik.com/fotos-gratis/bela-foto-aerea-de-uma-praia-com-colinas-ao-fundo-ao-por-do-sol_181624-24143.jpg?w=1380&t=st=1708452761~exp=1708453361~hmac=5059cf36de785c9fb676bbf6df388d4e4c92f9050dbdf4d66fc39c909d0a03fe",
                        thumb: "https://img.freepik.com/fotos-gratis/bela-foto-aerea-de-uma-praia-com-colinas-ao-fundo-ao-por-do-sol_181624-24143.jpg?w=1380&t=st=1708452761~exp=1708453361~hmac=5059cf36de785c9fb676bbf6df388d4e4c92f9050dbdf4d66fc39c909d0a03fe"
                    },
                    {
                        src: "book1/2.jpg",
                        thumb: "book1/thumb2.jpg"
                    },
                ]
            });
        })
    </script>
</body>

</html>
