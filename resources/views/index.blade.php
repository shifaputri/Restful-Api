<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Nilai Siswa</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background-color: #f3f4f6;
    }

    .container {
      width: 85%;
      margin: 60px auto;
      background-color: #ffffff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #111827;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background-color: #2563eb;
      color: #ffffff;
    }

    th, td {
      padding: 12px;
      text-align: center;
    }

    tbody tr:nth-child(even) {
      background-color: #f9fafb;
    }

    tbody tr:hover {
      background-color: #e5edff;
    }

    .empty {
      text-align: center;
      padding: 20px;
      color: #6b7280;
    }
  </style>
</head>

<body>

  <div class="container">
    <h2>Data Nilai Siswa</h2>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Tugas</th>
          <th>UTS</th>
          <th>UAS</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($scores as $index => $item)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item['nama'] ?? '-' }}</td>
            <td>{{ $item['tugas'] ?? '-' }}</td>
            <td>{{ $item['uts'] ?? '-' }}</td>
            <td>{{ $item['uas'] ?? '-' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">Data belum tersedia</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</body>
</html>
