const express = require('express');
const sql = require('mssql');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

// CONFIGURACIÓN DE TU SQL SERVER
const dbConfig = {
    user: 'sa', 
    password: '1234',
    server: 'TUF_SAAVEDRA', 
    database: 'Telefonia', 
    options: {
        encrypt: false, 
        trustServerCertificate: true 
    }
};

// Obtener usuarios
app.get('/api/usuarios', async (req, res) => {
    try {
        let pool = await sql.connect(dbConfig);
        let result = await pool.request().query('SELECT IdUsuario, Nombre, Correo, Saldo FROM USUARIO');
        res.json(result.recordset);
    } catch (err) {
        res.status(500).json({ error: "Error de conexión", detalle: err.message });
    }
});

// Insertar usuario
app.post('/api/usuarios', async (req, res) => {
    const { id, nombre, correo, contrasena, saldo } = req.body;
    try {
        let pool = await sql.connect(dbConfig);
        await pool.request()
            .input('id', sql.Int, id)
            .input('nombre', sql.VarChar(100), nombre)
            .input('correo', sql.VarChar(100), correo)
            .input('contrasena', sql.VarChar(255), contrasena)
            .input('saldo', sql.Money, saldo)
            // Agregamos explícitamente la columna IdAdministrador seteada en NULL
            .query('INSERT INTO USUARIO (IdUsuario, Nombre, Correo, Contrasena, Saldo, IdAdministrador) VALUES (@id, @nombre, @correo, @contrasena, @saldo, NULL)');
        
        res.json({ status: 'Usuario registrado exitosamente' });
    } catch (err) {
        // Corrección importante: Devolver siempre formato JSON para no romper el fetch del frontend
        res.status(500).json({ error: "Error al insertar en la base de datos", detalle: err.message });
    }
});

const PORT = 3000;
app.listen(PORT, () => {
    console.log(`Servidor backend corriendo en http://localhost:${PORT}`);
});