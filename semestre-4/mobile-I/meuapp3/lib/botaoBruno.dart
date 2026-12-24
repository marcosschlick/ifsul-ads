import 'package:flutter/material.dart';

class BotaoBruno extends StatelessWidget {
  final String title;
  final Function function;
  const BotaoBruno({required this.title, required this.function, super.key});

  @override
  Widget build(BuildContext context) {
    return ElevatedButton(
      style: ButtonStyle(
        backgroundColor: WidgetStatePropertyAll(Colors.blue),
        foregroundColor: WidgetStatePropertyAll(Colors.white),
        overlayColor: WidgetStatePropertyAll(Colors.black),
      ),
      onPressed: () {
        function();
      },
      child: Padding(
        padding: EdgeInsets.all(15.0),
        child: Text(
          title,
          style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
        ),
      ),
    );
  }
}
