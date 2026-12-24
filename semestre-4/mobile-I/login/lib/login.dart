import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

class TelaLogin extends StatefulWidget {
  const TelaLogin({super.key});

  @override
  State<TelaLogin> createState() => _TelaLoginState();
}

class _TelaLoginState extends State<TelaLogin> {
  var _hideText = true;
  var _controllerName = TextEditingController();
  var _controllerEmail = TextEditingController();
  var _controllerPhone = TextEditingController();
  var _controllerPassword = TextEditingController();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text("Tela de Registro"),
        centerTitle: true,
        backgroundColor: Colors.lightBlueAccent,
        foregroundColor: Colors.white,
      ),
      body: Container(
        width: double.infinity,
        margin: EdgeInsets.all(40),
        child: Column(
          children: [
            Image.asset("../assets/gremio.jpg", width: 200, height: 200),
            SizedBox(height: 100),
            TextField(
              controller: _controllerName,
              decoration: InputDecoration(
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(20),
                ),
                labelText: "Nome:",
                hintText: "Digite seu nome",
                prefixIcon: Icon(Icons.person),
              ),
            ),
            SizedBox(height: 10),
            TextField(
              controller: _controllerEmail,
              decoration: InputDecoration(
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(20),
                ),
                labelText: "Email:",
                hintText: "Digite seu Email",
                prefixIcon: Icon(Icons.mail),
              ),
            ),
            SizedBox(height: 10),
            TextField(
              controller: _controllerPhone,
              keyboardType: TextInputType.number,
              inputFormatters: <TextInputFormatter>[
                FilteringTextInputFormatter.digitsOnly,
              ],
              decoration: InputDecoration(
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(20),
                ),
                labelText: "Celular:",
                hintText: "Digite seu celular",
                prefixIcon: Icon(Icons.phone),
              ),
            ),
            SizedBox(height: 10),
            TextField(
              controller: _controllerPassword,
              obscureText: _hideText,
              decoration: InputDecoration(
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(20),
                ),
                labelText: "Senha:",
                hintText: "Digite sua senha",
                prefixIcon: Icon(Icons.password),
                suffixIcon: IconButton(
                  onPressed: () {
                    setState(() {
                      _hideText = !_hideText;
                    });
                  },
                  icon: _hideText
                      ? Icon(Icons.visibility)
                      : Icon(Icons.visibility_off),
                ),
              ),
            ),
            SizedBox(height: 15),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  print(_controllerName.text);
                  print(_controllerEmail.text);
                },
                child: Text("Enviar"),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
