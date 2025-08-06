<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Texto para Braille 3D - ETEC Ilha Solteira</title>
    <style>
        :root {
            --bg-light: linear-gradient(135deg, #fbeeee, #eef7fb);
            --bg-dark: #1e1e1e;
            --text-light: #333;
            --text-dark: #eee;
            --primary: #D32F2F; 
            --primary-dark: #C62828;
        }

        body {
            font: 16px/22px 'Roboto', Helvetica, Arial, sans-serif;
            max-width: 820px;
            margin: 20px auto;
            padding: 20px;
            background: var(--bg-light);
            color: var(--text-light);
            transition: background 0.5s, color 0.5s;
            animation: fadeIn 0.8s ease-in;
        }

        body.dark-mode {
            background: var(--bg-dark);
            color: var(--text-dark);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #logo-etec-fixed {
            position: fixed;
            top: 10px;
            left: 10px;
            max-width: 150px;
            z-index: 1000;
        }

        h1 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 20px;
            font-size: 2em;
        }

        #theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 15px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1001;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
        }

        #theme-toggle:hover {
            background-color: var(--primary-dark);
        }

        #viewer {
            border-radius: 8px;
            background-color: #ffffffcc;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 15px;
            transition: box-shadow 0.3s ease;
        }

        body.dark-mode #viewer {
            background-color: #2a2a2a;
        }

        canvas {
            cursor: grab;
            width: 100%;
            display: block;
            border-radius: 5px;
        }

        .parametersdiv {
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        body.dark-mode .parametersdiv {
            background-color: #2e2e2e;
        }

        .parametersdiv:hover {
            transform: scale(1.01);
        }

        .parametersdiv .header {
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 10px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            font-size: 1.1em;
        }

        .parametersdiv label {
            display: block;
            margin-bottom: 5px;
            color: inherit;
            font-weight: bold;
        }

        .parametersdiv input,
        .parametersdiv select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border 0.3s ease, box-shadow 0.3s ease;
            background: white;
            color: #000;
        }

        body.dark-mode .parametersdiv input,
        body.dark-mode .parametersdiv select {
            background: #444;
            color: #fff;
            border-color: #666;
        }

        .parametersdiv input:focus,
        .parametersdiv select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 6px rgba(255, 0, 0, 0.2);
            outline: none;
        }

        .parametersdiv button {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 24px;
            cursor: pointer;
            font-size: 1em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(255, 0, 0, 0.2);
        }

        .parametersdiv button:hover {
            background-color: var(--primary-dark);
            transform: scale(1.05);
        }

        .parametersdiv button:active {
            transform: scale(0.95);
            box-shadow: 0 2px 10px rgba(255, 0, 0, 0.3);
        }

        pre,
        code {
            font: 13px Monaco, monospace;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: #f0f0f0;
            padding: 10px;
            overflow-x: auto;
            margin-bottom: 10px;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 20px 0;
        }

        a {
            color: #e44d26;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #c83c1a;
            text-decoration: underline;
        }

        #logout-button {
            position: fixed;
            top: 70px;
            right: 20px;
            background-color: var(--primary);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            z-index: 1001;
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
                font-size: 16px;
            }

            #theme-toggle {
                padding: 8px;
                width: 45px;
                height: 45px;
            }

            #logo-etec-fixed {
                max-width: 120px;
            }

            #logout-button {
                top: 120px;
            }
        }

    </style>
    <link rel="stylesheet" type="text/css" href="css/styles.css" />
    <link rel="stylesheet" href="openjscad.css" type="text/css" />
    <script type="text/javascript" src="lightgl.js"></script>
    <script type="text/javascript" src="csg.js"></script>
    <script type="text/javascript" src="openjscad.js"></script>
    <script type="text/javascript" src="braille.jscad" charset="utf-8"></script>
    <script type="text/javascript" src="jquery-1.10.1.min.js"></script>

    <script>
        var gProcessor = null;
        var detailsOffset = 4;
        var detailsAmount = 7;

        // Show all exceptions to the user:
        OpenJsCad.AlertUserOfUncaughtExceptions();

        function onload() {
            gProcessor = new OpenJsCad.Processor(document.getElementById("viewer"));
            jQuery.get('braille.jscad', function (data) {
                gProcessor.setJsCad(data, "braille.jscad");
                showDetails(false);
            });

            adaptControls();
        }

        function adaptControls() {
            if (gProcessor.viewer != null)
                gProcessor.viewer.gl.clearColor(1, 1, 0.97, 1);

            $("#viewer .viewer")[0].style.backgroundColor = "white";
            $("#viewer .parametersdiv button")[0].onclick = parseParameters;

            var moreElement = "<hr/><p><a id='more'></a></p>";

            $("#viewer .parametersdiv .parameterstable").after(moreElement);

            setLanguage("portuguese");
        }

        function setLanguage(lang) {
            if (lang == "portuguese") {
                $("#viewer .parametersdiv button")[0].innerHTML = "Gerar Modelo 3D";
            }
        }

        function showDetails(show) {
            var tableRows = $("#viewer .parametersdiv .parameterstable tr");

            for (var i = detailsOffset; i < tableRows.length && i < detailsOffset + detailsAmount; i++) {
                tableRows[i].style.display = (show) ? "table-row" : "none";
            }

            var moreLink = $("#more")[0];
            moreLink.innerHTML = (show) ? "Menos Detalhes" : "Mais Detalhes";
            moreLink.href = "javascript:showDetails(" + !show + ");";
        }

        function parseParameters() {
            var param_form_size = $("#viewer .parametersdiv .parameterstable tr:eq(4) td:eq(1) input")[0];
            param_form_size.value = Math.min(Math.max(param_form_size.value, 0.0), 10.0);

            var param_dot_height = $("#viewer .parametersdiv .parameterstable tr:eq(5) td:eq(1) input")[0];
            param_dot_height.value = Math.min(Math.max(param_dot_height.value, 0.5), 0.8);

            var param_dot_diameter = $("#viewer .parametersdiv .parameterstable tr:eq(6) td:eq(1) input")[0];
            param_dot_diameter.value = Math.min(Math.max(param_dot_diameter.value, 1.4), 1.6);

            var param_plate_thickness = $("#viewer .parametersdiv .parameterstable tr:eq(7) td:eq(1) input")[0];
            param_plate_thickness.value = Math.max(param_plate_thickness.value, 0.0);

            var param_resolution = $("#viewer .parametersdiv .parameterstable tr:eq(10) td:eq(1) input")[0];
            var isnumber = !isNaN(parseInt(param_resolution.value)) && isFinite(param_resolution.value);
            var resolution = (isnumber) ? parseInt(param_resolution.value) : 0;
            resolution = Math.min(Math.max(param_resolution.value, 10), 30);
            resolution += (resolution % 2);
            param_resolution.value = resolution;

            gProcessor.rebuildSolid();
        }

        function toggleTheme() {
            document.body.classList.toggle("dark-mode");
            const theme = document.body.classList.contains("dark-mode") ? "dark" : "light";
            localStorage.setItem("site-theme", theme);
        }

        window.onload = function () {
            const savedTheme = localStorage.getItem("site-theme");
            if (savedTheme === "dark") {
                document.body.classList.add("dark-mode");
            }

            gProcessor = new OpenJsCad.Processor(document.getElementById("viewer"));
            jQuery.get('braille.jscad', function (data) {
                gProcessor.setJsCad(data, "braille.jscad");
                showDetails(false);
            });

            adaptControls();
        };

    </script>
</head>

<body onload="onload()">
    <button id="theme-toggle" onclick="toggleTheme()">Alterar tema</button>
    <a href="logout.php" id="logout-button">Sair</a>
    
    <img id="logo-etec-fixed" src="https://vestibulinho.etec.sp.gov.br/wp-content/uploads/2025/04/logo_etec_cps-2048x530.png" alt="Logo ETEC Ilha Solteira">
    <h1>Gerador de Texto para Braille 3D</h1>
    
    <div id="viewer"></div>
</body>

</html>
           