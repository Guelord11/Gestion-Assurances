<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <td>Id</td>
            <td>Libelle</td>
        </tr>
        @foreach($typeass as $t)

            <tr>
                <td>{{$t->id}}</td>
                <td>{{$t->libelle}}</td>
                <td>
                    <button>Supprimer </button>
                    <button>Modifier </button>
                </td>
            </tr>

        @endforeach
    </table>
</body>
</html>
