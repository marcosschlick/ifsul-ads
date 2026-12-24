package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class BloquearEngateSemFreioTest {
    private Freio freio;
    private Transmissao transmissao;
    private Painel painel;
    private Luz luzFreio;

    @BeforeEach
    void setup() {
        luzFreio = new Luz(Luz.Tipo.FREIO);
        freio = new Freio(luzFreio);
        transmissao = new Transmissao();
        painel = new Painel();
    }

    @Test
    @DisplayName("Bloquear engate sem freio")
    void bloquearEngateSemFreio() {
        freio.soltarPedal();

        if (!freio.isPedalPressionado()) {
            transmissao.bloquearEngate();
            painel.ativarAlertaEngateBloqueado();
        }

        assertTrue(transmissao.isEngateBloqueado());
        assertTrue(painel.isAlertaEngateBloqueadoAtivo());
    }
}