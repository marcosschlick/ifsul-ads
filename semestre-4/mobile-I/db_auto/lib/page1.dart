import 'package:db_auto/auto.dart';
import 'package:db_auto/autoDAO.dart';
import 'package:flutter/material.dart';

class Page1 extends StatefulWidget {
  const Page1({super.key});

  @override
  State<Page1> createState() => _Page1State();
}

class _Page1State extends State<Page1> {
  final _DAOauto = Autodao();
  Auto? _autoAtual;
  final _controlMarca = TextEditingController();
  final _controlCor = TextEditingController();
  List<Auto> _listAuto = [];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text("APP Banco de Dados Auto"),
        backgroundColor: Colors.red,
        foregroundColor: Colors.white,
      ),
      body: Column(
        children: [
          TextField(controller: _controlMarca),
          TextField(controller: _controlCor),
          SizedBox(
            width: MediaQuery.of(context).size.width,
            child: ElevatedButton(
              onPressed: () {
                // adicionar ou editar
              },
              child: Text("Salvar/Editar"),
            ),
          ),
          Expanded(
            child: ListView.builder(
              itemCount: _listAuto.length,
              itemBuilder: (ctx, index) {
                return ListTile(
                  title: Text("${_listAuto[index].marca}"),
                  subtitle: Text("${_listAuto[index].cor}"),
                  trailing: IconButton(
                    onPressed: () {
                      // usaremos para deletar
                    },
                    icon: Icon(Icons.delete),
                  ),
                  onTap: () {
                    // carregar campos para editar
                  },
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
