<!--<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="css/estilos.css">
    <title>Cerrar Sesión</title>
</head>
<body>
    <div class="contenedor">
        <h1 class="titulo">Contenido del Sitio</h1>
        <a href="cerrar.php">Cerrar Sesión</a>
        <hr class="border"/>
        <div class="contenido">
            <article>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quibusdam tenetur, hic ullam est adipisci voluptate voluptas omnis veniam maxime qui iusto recusandae culpa, tempora dolore in nisi illo ea? Labore.
                Vero, odio sapiente repudiandae natus earum aperiam esse quas fugiat doloremque unde, minima voluptatem veniam ipsa suscipit exercitationem saepe facilis dolore culpa totam soluta iure, corporis optio nam! Incidunt, error!
                Cupiditate quia vel necessitatibus nulla mollitia! Dicta voluptas voluptatibus, deserunt voluptate iusto facere maiores culpa natus? Ad, aut repellat ipsam doloremque illo voluptatum labore nam vitae nisi delectus magni porro.</p>

                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet optio soluta tenetur tempore minima perferendis sequi nemo. Consequatur nihil tempore ipsa, debitis, nemo voluptatem sit quia tempora quasi laborum rerum.
                Id reprehenderit ab rem dolor laborum iusto quibusdam similique! Odio, a neque iste illo repellat eaque facilis nobis quam ullam, in assumenda ratione aliquam quasi harum debitis fugit, exercitationem temporibus!
                Pariatur eligendi quam vero nulla fuga. Tempore reprehenderit nobis cum ut dicta veritatis culpa magni nisi repellendus. Laborum eaque praesentium accusantium itaque sint, nulla debitis, laudantium, harum dicta dignissimos repellat!</p>
            </article>
        </div>
    </div>
</body>
</html>-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reserva de Mesas</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

    <div class="container">
        <h1>Reserva de Mesas en el Restaurante</h1>
        <a href="cerrar.php">Cerrar Sesión</a>
        <h2>Mesas Disponibles</h2>
        <div id="availableTables" class="table-list"></div>

        <h2>Mesas Ocupadas</h2>
        <div id="occupiedTables" class="table-list"></div>

        <h2>Realizar Reserva</h2>
        <input type="text" id="customerName" placeholder="Nombre del cliente" />
        <input type="number" id="tableNumber" placeholder="Número de Mesa" min="1" />
        <input type="date" id="reservationDate" placeholder="Fecha de reserva" />
        <input type="time" id="reservationTime" placeholder="Hora de reserva" />
        <button id="reserveButton">Reservar Mesa</button>

                   <h2>Emitir Reporte de Reservas</h2>
        <button id="reportButton">Generar reporte</button>
        <pre id="reportOutput"></pre>
    </div>

    <script src="script.js"></script>
</body>
</html>