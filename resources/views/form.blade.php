<!DOCTYPE html>
<html>
<head>
    <title>Form simulasi input data sensor</title>
</head>
<body>
    <h2>Input Data Sensor</h2>
    <form action="/proses" method="post">
    @csrf
    <label>Lokasi:</label>
    <input type="text" name="Lokasi"><br><br>

    <label>Ketinggian Air:</label>
    <input type="number" name="Ketinggian Air"><br><br>

    <label>Curah Hujan:</label>
    <input type="number" name="Curah Hujan"><br><br>

    <label>Kelembapan Tanah:</label>
    <input type="number" name="Kelembapan tanah"><br><br>



    <button type="submit">Kirim</button>
    <form>
</body>
</html>