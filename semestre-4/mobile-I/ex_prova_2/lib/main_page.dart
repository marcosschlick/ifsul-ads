import 'package:flutter/material.dart';

class MainPage extends StatefulWidget {
  const MainPage({super.key});

  @override
  State<MainPage> createState() => _MainPageState();
}

class _MainPageState extends State<MainPage> {
  var list = ["Victor Alves", "Abner Guedes"];
  final _nomeController = TextEditingController();

  addUser(String name) {
    setState(() {
      list.add(name);
    });
  }

  removeUser(int index) {
    setState(() {
      list.removeAt(index);
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        centerTitle: true,
        title: Text("Simulado Prova"),
        backgroundColor: const Color.fromARGB(255, 124, 172, 255),
      ),
      body: Container(
        margin: EdgeInsets.all(10),
        child: Card(
          elevation: 20,
          child: Row(
            children: [
              Expanded(
                flex: 1,
                child: Column(
                  children: [
                    TextField(
                      controller: _nomeController,
                      decoration: const InputDecoration(
                        hintText: 'Nome do professor',
                        border: OutlineInputBorder(),
                      ),
                    ),
                    ElevatedButton(
                      onPressed: () {
                        addUser(_nomeController.text);
                        _nomeController.clear();
                      },
                      child: Text("Salvar"),
                    ),
                  ],
                ),
              ),
              Expanded(
                flex: 1,
                child: ListView.builder(
                  itemCount: list.length,
                  itemBuilder: (ctx, index) {
                    return ListTile(
                      title: Text(list[index]),
                      trailing: IconButton(
                        onPressed: () {
                          removeUser(index);
                        },
                        icon: Icon(Icons.close),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
