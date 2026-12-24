package matematicaDiscreta;

import java.util.Scanner;

public class exercicio2 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite o seu salário atual: ");
		double salario = enter.nextDouble();
		System.out.print("Digite o percentual de aumento: ");
		double percentual = enter.nextDouble();
		System.out.print("O novo salário é de " + salario * (1 + (percentual / 100)) + " reais.");
		enter.close();
	}
}
