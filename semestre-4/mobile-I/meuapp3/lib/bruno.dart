import 'package:flutter/material.dart';
import 'package:meuapp3/botaoBruno.dart';

class Bruno extends StatelessWidget {
  const Bruno({super.key});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          BotaoBruno(
            title: 'Botão do bruno 1',
            function: () => print("Botaão do bruno 1"),
          ),
          SizedBox(height: 30),
          BotaoBruno(
            title: 'Botão do bruno 2',
            function: () => print("Botaão do bruno 2"),
          ),
          SizedBox(height: 30),
          BotaoBruno(
            title: 'Botão do bruno 3',
            function: () => print("Botaão do bruno 3"),
          ),
          SizedBox(height: 30),
          BotaoBruno(
            title: 'Botão do bruno 4',
            function: () => print("Botaão do bruno 4"),
          ),
        ],
      ),
    );
  }
}
