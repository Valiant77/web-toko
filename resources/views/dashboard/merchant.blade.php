<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard | {{ $stall->name ?? "N/A"}}</title>
    </head>
    <body>
        @if ($stall == [])
            <h1>Kamu belum mendaftarkan tokomu!</h1>
            <a href="/stall/create"><button>KLIK!</button></a>
        @else
            <h1>Hore!</h1>
        @endif
    </body>
</html>