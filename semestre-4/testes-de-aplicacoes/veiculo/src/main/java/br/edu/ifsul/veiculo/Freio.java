/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package br.edu.ifsul.veiculo;

// Freio.java
public class Freio {

    private boolean pedalPressionado;
    private final Luz luzDeFreio;

    public Freio(Luz luzDeFreio) {
        if (luzDeFreio == null || luzDeFreio.getTipo() != Luz.Tipo.FREIO) {
            throw new IllegalArgumentException("Luz de freio inválida");
        }
        this.luzDeFreio = luzDeFreio;
    }

    public void pressionarPedal() {
        pedalPressionado = true;
        luzDeFreio.ligar();    // INTEGRAÇÃO: Freio -> Luz (acende luz de freio)
    }

    public void soltarPedal() {
        pedalPressionado = false;
        luzDeFreio.desligar(); // INTEGRAÇÃO: Freio -> Luz (apaga luz de freio)
    }

    public boolean isPedalPressionado() {
        return pedalPressionado;
    }

    public Luz getLuzDeFreio() {
        return luzDeFreio;
    }
}
