package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class LuzPortaAbertaComBeepTest {
    private Porta porta;
    private Luz luzPorta;
    private Painel painel;

    @BeforeEach
    void setup() {
        porta = new Porta();
        luzPorta = new Luz(Luz.Tipo.INTERNA);
        painel = new Painel();
    }

    @Test
    @DisplayName("Luz de porta aberta com beep")
    void luzPortaAbertaComBeep() {
        porta.abrir();

        if (porta.isAberta()) {
            luzPorta.ligar();
            painel.ativarLuzPortaAberta();
            painel.ativarBeep();
        }

        assertTrue(luzPorta.isLigada());
        assertTrue(painel.isLuzPortaAbertaAtiva());
        assertTrue(painel.isBeepAtivo());
    }
}