package matematicaDiscreta;

import java.util.Scanner;

public class exercicio7 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite a quantidade de horas trabalhadas no mês: ");
		int horas = enter.nextInt();
		System.out.print("Digite o valor da hora de trabalho: ");
		double valor = enter.nextDouble();

		if (horas > 40) {

			System.out.println("Você ganhará " + ((40 * valor) + ((horas - 40) * (valor * 1.5))) + " reais");
		} else {
			System.out.println("Você ganhará " + horas * valor + " reais");
		}
		enter.close();
	}
}
