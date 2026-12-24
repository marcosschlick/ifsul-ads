/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package br.edu.ifsul.veiculo;

// Luz.java
public class Luz {

    public enum Tipo { FAROL, FREIO, SETA, INTERNA }

    private final Tipo tipo;
    private boolean ligada;
    private boolean funcional = true;

    public Luz(Tipo tipo) {
        this.tipo = tipo;
    }

    public void ligar() {
        if (!funcional) {
            throw new IllegalStateException("Luz queimada");
        }
        ligada = true;
    }

    public void desligar() {
        ligada = false;
    }

    public boolean isLigada() {
        return ligada;
    }

    public Tipo getTipo() {
        return tipo;
    }

    public boolean isFuncional() {
        return funcional;
    }

    public void queimar() {
        funcional = false;
        ligada = false;
    }

    public void reparar() {
        funcional = true;
    }
}

