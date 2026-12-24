import 'package:flutter/material.dart';
import 'package:modal_screen/tarefa.dart';

class Page1 extends StatefulWidget {
  const Page1({super.key});

  @override
  State<Page1> createState() => _Page1State();
}

class _Page1State extends State<Page1> {
  void delete(int index) {
    setState(() {
      tarefas.removeAt(index);
    });
  }

  var tarefas = [
    Tarefa(
      name: "inscrição robocharq",
      desc: "se inscrever em duas categorias na robocharq",
    ),
    Tarefa(
      name: "inscrição robocharq",
      desc: "se inscrever em duas categorias na robocharq",
    ),
    Tarefa(
      name: "inscrição robocharq",
      desc: "se inscrever em duas categorias na robocharq",
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: Colors.blue,
        foregroundColor: Colors.white,
        title: Text("Lista de Tarefas"),
      ),
      body: ListView.builder(
        itemCount: tarefas.length,
        itemBuilder: (context, index) {
          return ListTile(
            title: Text(tarefas[index].name),
            subtitle: Text(tarefas[index].desc),
            trailing: IconButton(
              onPressed: () {
                setState(() {
                  delete(index);
                });
              },
              icon: Icon(Icons.delete),
            ),
          );
        },
      ),
    );
  }
}
