package matematicaDiscreta;

import java.util.Scanner;

public class exercicio3 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite o valor do carro de fábrica: ");
		double carro = enter.nextDouble();
		System.out.print(
				"O custo final do consumidor equivale à " + (carro + (carro * 0.45) + (carro * 0.28)) + " reais.");
		enter.close();
	}
}
