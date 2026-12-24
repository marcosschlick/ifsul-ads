package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class AlertaPneuBaixaPressaoTest {
    private Pneu pneu;
    private Painel painel;
    private Luz luzAlerta;

    @BeforeEach
    void setup() {
        pneu = new Pneu();
        painel = new Painel();
        luzAlerta = new Luz(Luz.Tipo.INTERNA);
    }

    @Test
    @DisplayName("Alerta de pneu com baixa pressão")
    void alertaPneuBaixaPressao() {
        pneu.setPressao(25.0);

        if (pneu.isPressaoBaixa()) {
            painel.ativarAlertaPneuBaixaPressao();
            luzAlerta.ligar();
        }

        assertTrue(painel.isAlertaPneuBaixaPressaoAtivo());
        assertTrue(luzAlerta.isLigada());
    }
}