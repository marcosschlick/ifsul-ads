package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class AvisoChuvaAjustesTest {
    private Luz farol;
    private Pneu pneu;
    private Motor motor;
    private Painel painel;
    private SistemaDirecao direcao;

    @BeforeEach
    void setup() {
        farol = new Luz(Luz.Tipo.FAROL);
        pneu = new Pneu();
        motor = new Motor();
        painel = new Painel();
        direcao = new SistemaDirecao();
    }

    @Test
    @DisplayName("Aviso de chuva com ajustes básicos")
    void avisoChuvaAjustes() {
        farol.ligar();
        pneu.setPressao(32.0);
        motor.setRpm(2500);
        direcao.ajustarAssistenciaVelocidade(40);

        painel.setRpm(motor.getRpm());

        assertTrue(farol.isLigada());
        assertFalse(pneu.isPressaoBaixa());
        assertEquals(2500, painel.getRpm());
        assertEquals(50, direcao.getIntensidadeAssistencia());
    }
}