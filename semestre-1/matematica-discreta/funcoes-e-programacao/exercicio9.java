package matematicaDiscreta;

import java.util.Scanner;

public class exercicio9 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite o nome de um produto: ");
		String nome = enter.nextLine();
		System.out.print("Digite a quantidade adquirida: ");
		int quantidade = enter.nextInt();
		System.out.print("Digite o preço unitário: ");
		int preco = enter.nextInt();
		double desconto = 0;
		if (quantidade <= 5) {
			desconto = 2;
		} else if (quantidade > 5 & quantidade <= 10) {
			desconto = 3;
		} else if (quantidade > 10) {
			desconto = 5;
		}
		System.out.println("O total à pagar pelo " + nome + " será " + ((preco * quantidade) * (1 - (desconto / 100)))
				+ " reais.");
		enter.close();
	}
}
