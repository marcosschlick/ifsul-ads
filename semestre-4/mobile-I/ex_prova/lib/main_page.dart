import 'package:ex_prova/item.dart';
import 'package:flutter/material.dart';

class MainPage extends StatefulWidget {
  const MainPage({super.key});

  @override
  State<MainPage> createState() => _MainPageState();
}

class _MainPageState extends State<MainPage> {
  final TextEditingController _nameController = TextEditingController();
  final TextEditingController _descriptionController = TextEditingController();

  void addItem(Item item) {
    setState(() {
      itens.add(item);
    });
  }

  void delete(index) {
    setState(() {
      itens.removeAt(index);
    });
  }

  var itens = [
    Item(name: "Arroz", description: "Prato Fino 5kg"),
    Item(name: "Café", description: "3 Corações Gourmet Cerrado Mineiro 250g"),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: const Color.fromARGB(255, 88, 164, 252),
        foregroundColor: Colors.white,
        title: Text("Lista para o mercado"),
      ),
      body: Container(
        padding: EdgeInsets.all(16),
        child: Card(
          child: Container(
            padding: EdgeInsets.all(16),
            child: Row(
              children: [
                Expanded(
                  child: Column(
                    children: [
                      TextField(
                        keyboardType: TextInputType.text,
                        controller: _nameController,
                        decoration: InputDecoration(
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                          ),
                          labelText: "Nome",
                          hintText: "Digite o nome do produto",
                        ),
                      ),
                      SizedBox(height: 16),
                      TextField(
                        keyboardType: TextInputType.text,
                        controller: _descriptionController,
                        decoration: InputDecoration(
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                          ),
                          labelText: "Descrição",
                          hintText: "Digite a descrição do produto",
                        ),
                      ),
                      SizedBox(height: 16),
                      ElevatedButton(
                        onPressed: () {
                          if (_nameController.text.isNotEmpty &&
                              _descriptionController.text.isNotEmpty) {
                            addItem(
                              Item(
                                name: _nameController.text,
                                description: _descriptionController.text,
                              ),
                            );
                            _nameController.clear();
                            _descriptionController.clear();
                          }
                        },
                        child: Text("Adicionar"),
                      ),
                    ],
                  ),
                ),

                SizedBox(width: 16),

                Expanded(
                  child: ListView.builder(
                    itemCount: itens.length,
                    itemBuilder: (context, index) {
                      return ListTile(
                        title: Text(itens[index].name),
                        subtitle: Text(itens[index].description),
                        trailing: IconButton(
                          onPressed: () {
                            delete(index);
                          },
                          icon: Icon(Icons.delete),
                        ),
                      );
                    },
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
